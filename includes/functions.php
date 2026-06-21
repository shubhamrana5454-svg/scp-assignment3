<?php

require_once __DIR__ . '/../config/db.php';

if (file_exists(__DIR__ . '/../config/student.php')) {
    require_once __DIR__ . '/../config/student.php';
}

function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    return $pdo;
}

function baseUrl(): string
{
    static $base = null;

    if ($base !== null) {
        return $base;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

    if (preg_match('#^(.*)/pages/[a-zA-Z0-9_-]+\.php$#', $scriptName, $matches)) {
        $base = $matches[1];
    } elseif (preg_match('#^(.*)/index\.php$#', $scriptName, $matches)) {
        $base = $matches[1];
    } else {
        $directory = dirname($scriptName);
        $base = ($directory === '/' || $directory === '\\' || $directory === '.') ? '' : $directory;
    }

    if ($base === '/') {
        $base = '';
    }

    return $base;
}

function appUrl(string $path = ''): string
{
    $base = baseUrl();
    $path = ltrim($path, '/');

    if ($path === '') {
        return $base === '' ? '/' : $base . '/';
    }

    return ($base === '' ? '' : $base) . '/' . $path;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . appUrl($path));
    exit;
}

function setFlash(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function allowedObjectClasses(): array
{
    return ['Safe', 'Euclid', 'Keter', 'Neutralized'];
}

function allowedStatuses(): array
{
    return ['Active', 'Archived', 'Neutralized'];
}

function objectClassBadgeClass(string $objectClass): string
{
    return match ($objectClass) {
        'Safe'        => 'bg-success',
        'Euclid'      => 'bg-warning text-dark',
        'Keter'       => 'bg-danger',
        'Neutralized' => 'bg-secondary',
        default       => 'bg-secondary',
    };
}

function statusBadgeClass(string $status): string
{
    return match ($status) {
        'Active'      => 'bg-success',
        'Archived'    => 'bg-secondary',
        'Neutralized' => 'bg-dark',
        default       => 'bg-secondary',
    };
}

function validateScpInput(array $input, ?int $excludeId = null): array
{
    $data = [
        'scp_number'             => trim((string) ($input['scp_number'] ?? '')),
        'object_class'           => trim((string) ($input['object_class'] ?? '')),
        'containment_procedures' => trim((string) ($input['containment_procedures'] ?? '')),
        'description'            => trim((string) ($input['description'] ?? '')),
        'image_url'              => trim((string) ($input['image_url'] ?? '')),
        'status'                 => trim((string) ($input['status'] ?? 'Active')),
    ];

    $errors = [];

    if ($data['scp_number'] === '') {
        $errors['scp_number'] = 'SCP number is required.';
    } elseif (!preg_match('/^SCP-\d{1,4}$/i', $data['scp_number'])) {
        $errors['scp_number'] = 'SCP number must follow the format SCP-XXX (e.g. SCP-173).';
    } else {
        $data['scp_number'] = strtoupper($data['scp_number']);
    }

    if ($data['object_class'] === '') {
        $errors['object_class'] = 'Object class is required.';
    } elseif (!in_array($data['object_class'], allowedObjectClasses(), true)) {
        $errors['object_class'] = 'Please select a valid object class.';
    }

    if ($data['containment_procedures'] === '') {
        $errors['containment_procedures'] = 'Containment procedures are required.';
    }

    if ($data['description'] === '') {
        $errors['description'] = 'Description is required.';
    }

    if ($data['status'] === '') {
        $errors['status'] = 'Status is required.';
    } elseif (!in_array($data['status'], allowedStatuses(), true)) {
        $errors['status'] = 'Please select a valid status.';
    }

    if ($data['image_url'] !== '' && !filter_var($data['image_url'], FILTER_VALIDATE_URL) && !preg_match('/^assets\/images\/scp\/[a-zA-Z0-9._-]+$/', $data['image_url'])) {
        $errors['image_url'] = 'Image URL must be a valid URL or a local assets path.';
    }

    if ($data['scp_number'] !== '' && !isset($errors['scp_number'])) {
        $pdo = getDbConnection();
        $sql = 'SELECT id FROM scp_subjects WHERE scp_number = :scp_number';
        $params = ['scp_number' => $data['scp_number']];

        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $excludeId;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        if ($stmt->fetch()) {
            $errors['scp_number'] = 'This SCP number already exists in the database.';
        }
    }

    return [
        'data'   => $data,
        'errors' => $errors,
    ];
}

function getAllScpSubjects(): array
{
    $pdo = getDbConnection();
    $stmt = $pdo->query(
        'SELECT id, scp_number, object_class, status, description, image_url, created_at, updated_at
         FROM scp_subjects
         ORDER BY CAST(SUBSTRING(scp_number, 5) AS UNSIGNED) ASC'
    );

    return $stmt->fetchAll();
}

function getScpSubjectById(int $id): ?array
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT * FROM scp_subjects WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $subject = $stmt->fetch();

    return $subject ?: null;
}

function createScpSubject(array $data): void
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'INSERT INTO scp_subjects
            (scp_number, object_class, containment_procedures, description, image_url, status)
         VALUES
            (:scp_number, :object_class, :containment_procedures, :description, :image_url, :status)'
    );

    $stmt->execute([
        'scp_number'             => $data['scp_number'],
        'object_class'           => $data['object_class'],
        'containment_procedures' => $data['containment_procedures'],
        'description'            => $data['description'],
        'image_url'              => $data['image_url'] !== '' ? $data['image_url'] : null,
        'status'                 => $data['status'],
    ]);
}

function updateScpSubject(int $id, array $data): void
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'UPDATE scp_subjects SET
            scp_number = :scp_number,
            object_class = :object_class,
            containment_procedures = :containment_procedures,
            description = :description,
            image_url = :image_url,
            status = :status
         WHERE id = :id'
    );

    $stmt->execute([
        'id'                     => $id,
        'scp_number'             => $data['scp_number'],
        'object_class'           => $data['object_class'],
        'containment_procedures' => $data['containment_procedures'],
        'description'            => $data['description'],
        'image_url'              => $data['image_url'] !== '' ? $data['image_url'] : null,
        'status'                 => $data['status'],
    ]);
}

function deleteScpSubject(int $id): bool
{
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('DELETE FROM scp_subjects WHERE id = :id');
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() > 0;
}

function excerpt(string $text, int $length = 140): string
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }

    return rtrim(mb_substr($text, 0, $length)) . '...';
}

function resolveImageUrl(?string $imageUrl): ?string
{
    if ($imageUrl === null || $imageUrl === '') {
        return null;
    }

    if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        return $imageUrl;
    }

    return appUrl($imageUrl);
}
