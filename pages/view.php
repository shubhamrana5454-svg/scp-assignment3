<?php

require_once __DIR__ . '/../includes/functions.php';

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

$pageTitle = $subject['scp_number'];
$activePage = 'list';
$imageSrc = resolveImageUrl($subject['image_url']);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb scp-breadcrumb">
            <li class="breadcrumb-item"><a href="<?= e(appUrl('pages/list.php')) ?>">All Subjects</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($subject['scp_number']) ?></li>
        </ol>
    </nav>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="scp-card card">
            <div class="card-header scp-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h4 mb-0"><?= e($subject['scp_number']) ?></h2>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge <?= e(objectClassBadgeClass($subject['object_class'])) ?>">
                        <?= e($subject['object_class']) ?>
                    </span>
                    <span class="badge <?= e(statusBadgeClass($subject['status'])) ?>">
                        <?= e($subject['status']) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <section class="mb-4">
                    <h3 class="h5 scp-section-title">Special Containment Procedures</h3>
                    <p class="scp-body-text mb-0"><?= nl2br(e($subject['containment_procedures'])) ?></p>
                </section>

                <section>
                    <h3 class="h5 scp-section-title">Description</h3>
                    <p class="scp-body-text mb-0"><?= nl2br(e($subject['description'])) ?></p>
                </section>
            </div>
            <div class="card-footer scp-card-footer text-muted small">
                Created: <?= e(date('d M Y H:i', strtotime($subject['created_at']))) ?>
                <?php if ($subject['updated_at'] !== $subject['created_at']): ?>
                    &middot; Updated: <?= e(date('d M Y H:i', strtotime($subject['updated_at']))) ?>
                <?php endif; ?>
            </div>
        </article>
    </div>

    <div class="col-lg-4">
        <div class="scp-card card mb-4">
            <div class="card-body">
                <?php if ($imageSrc !== null): ?>
                    <img
                        src="<?= e($imageSrc) ?>"
                        alt="Image of <?= e($subject['scp_number']) ?>"
                        class="img-fluid rounded scp-subject-image mb-3"
                        onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');"
                    >
                    <div class="scp-image-placeholder d-none text-center py-4">
                        <i class="bi bi-image display-4 text-muted"></i>
                        <p class="text-muted small mt-2 mb-0">Image not available</p>
                    </div>
                <?php else: ?>
                    <div class="scp-image-placeholder text-center py-4">
                        <i class="bi bi-image display-4 text-muted"></i>
                        <p class="text-muted small mt-2 mb-0">No image on file</p>
                    </div>
                <?php endif; ?>

                <div class="d-grid gap-2">
                    <a href="<?= e(appUrl('pages/edit.php?id=' . $subject['id'])) ?>" class="btn btn-scp-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Subject
                    </a>
                    <a href="<?= e(appUrl('pages/delete.php?id=' . $subject['id'])) ?>" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i>Delete Subject
                    </a>
                    <a href="<?= e(appUrl('pages/list.php')) ?>" class="btn btn-outline-light">
                        <i class="bi bi-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
