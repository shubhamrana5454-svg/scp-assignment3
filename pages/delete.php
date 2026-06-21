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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirmed = filter_input(INPUT_POST, 'confirm', FILTER_VALIDATE_INT);

    if ($confirmed === 1) {
        try {
            if (deleteScpSubject($id)) {
                setFlash('success', $subject['scp_number'] . ' has been permanently removed from the database.');
            } else {
                setFlash('error', 'The SCP subject could not be deleted.');
            }
        } catch (PDOException $exception) {
            setFlash('error', 'Failed to delete the SCP subject. Please try again.');
        }

        redirect('pages/list.php');
    }

    setFlash('warning', 'Deletion cancelled. No changes were made.');
    redirect('pages/view.php?id=' . $id);
}

$pageTitle = 'Delete ' . $subject['scp_number'];
$activePage = 'list';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="scp-card card border-danger">
            <div class="card-header scp-card-header bg-danger text-white">
                <h2 class="h4 mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Deletion
                </h2>
            </div>
            <div class="card-body">
                <p class="lead mb-3">
                    Are you sure you want to permanently delete <strong><?= e($subject['scp_number']) ?></strong>?
                </p>
                <p class="text-muted">
                    This action cannot be undone. All containment procedures, descriptions, and metadata for this subject will be removed from the Foundation database.
                </p>

                <dl class="row scp-delete-summary mb-4">
                    <dt class="col-sm-4">Object Class</dt>
                    <dd class="col-sm-8">
                        <span class="badge <?= e(objectClassBadgeClass($subject['object_class'])) ?>">
                            <?= e($subject['object_class']) ?>
                        </span>
                    </dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge <?= e(statusBadgeClass($subject['status'])) ?>">
                            <?= e($subject['status']) ?>
                        </span>
                    </dd>

                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8"><?= e(excerpt($subject['description'], 200)) ?></dd>
                </dl>

                <form method="post" action="<?= e(appUrl('pages/delete.php?id=' . $id)) ?>" class="d-flex flex-wrap gap-2">
                    <input type="hidden" name="confirm" value="1">
                    <button type="submit" class="btn btn-danger" data-confirm-delete="true">
                        <i class="bi bi-trash me-1"></i>Yes, Delete Permanently
                    </button>
                    <a href="<?= e(appUrl('pages/view.php?id=' . $id)) ?>" class="btn btn-outline-light">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
