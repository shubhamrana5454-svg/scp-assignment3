<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/scp-form.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    setFlash('error', 'Invalid SCP subject ID.');
    redirect('pages/list.php');
}

try {
    $subject = getScpSubjectById($id);
} catch (PDOException $exception) {
    setFlash('error', 'Unable to retrieve the SCP subject. Please check your database connection.');
    redirect('pages/list.php');
}

if ($subject === null) {
    setFlash('error', 'SCP subject not found.');
    redirect('pages/list.php');
}

$pageTitle = 'Edit ' . $subject['scp_number'];
$activePage = 'create';

$values = [
    'scp_number'             => (string) $subject['scp_number'],
    'object_class'           => (string) $subject['object_class'],
    'containment_procedures' => (string) $subject['containment_procedures'],
    'description'            => (string) $subject['description'],
    'image_url'              => (string) ($subject['image_url'] ?? ''),
    'status'                 => (string) $subject['status'],
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateScpInput($_POST, $id);
    $values = $validation['data'];
    $values['scp_number'] = (string) $subject['scp_number'];
    $errors = $validation['errors'];

    if ($errors === []) {
        try {
            updateScpSubject($id, $values);
            setFlash('success', $subject['scp_number'] . ' has been successfully updated.');
            redirect('pages/view.php?id=' . $id);
        } catch (PDOException $exception) {
            setFlash('error', 'Failed to update the SCP subject. Please try again.');
        }
    } else {
        setFlash('error', 'Please correct the highlighted errors before submitting.');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb scp-breadcrumb">
            <li class="breadcrumb-item"><a href="<?= e(appUrl('pages/list.php')) ?>">All Subjects</a></li>
            <li class="breadcrumb-item"><a href="<?= e(appUrl('pages/view.php?id=' . $id)) ?>"><?= e($subject['scp_number']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="scp-card card">
            <div class="card-header scp-card-header">
                <h2 class="h4 mb-0">Edit <?= e($subject['scp_number']) ?></h2>
            </div>
            <div class="card-body">
                <form method="post" action="<?= e(appUrl('pages/edit.php?id=' . $id)) ?>" novalidate>
                    <?php renderScpForm($values, $errors, 'Update Subject', true); ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
