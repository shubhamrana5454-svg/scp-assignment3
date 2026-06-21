<?php

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'SCP Subject Registry';
$activePage = 'list';

try {
    $subjects = getAllScpSubjects();
} catch (PDOException $exception) {
    setFlash('error', 'Unable to connect to the database. Please check your configuration and import the SQL scripts.');
    $subjects = [];
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <p class="text-muted mb-0">Manage anomalous entities, locations, and objects in the Foundation database.</p>
    </div>
    <a href="<?= e(appUrl('pages/create.php')) ?>" class="btn btn-scp-primary">
        <i class="bi bi-plus-lg me-1"></i>Add New Subject
    </a>
</div>

<?php if (count($subjects) === 0): ?>
    <div class="scp-card card text-center py-5">
        <div class="card-body">
            <i class="bi bi-inbox display-4 text-muted mb-3"></i>
            <h2 class="h4">No SCP subjects found</h2>
            <p class="text-muted mb-4">Import the database seed file or create your first subject record.</p>
            <a href="<?= e(appUrl('pages/create.php')) ?>" class="btn btn-scp-primary">Create Subject</a>
        </div>
    </div>
<?php else: ?>
    <div class="d-none d-lg-block">
        <div class="scp-card card">
            <div class="table-responsive">
                <table class="table table-dark table-hover scp-table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">SCP Number</th>
                            <th scope="col">Object Class</th>
                            <th scope="col">Status</th>
                            <th scope="col">Description</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td>
                                    <a href="<?= e(appUrl('pages/view.php?id=' . $subject['id'])) ?>" class="scp-link fw-semibold">
                                        <?= e($subject['scp_number']) ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="badge <?= e(objectClassBadgeClass($subject['object_class'])) ?>">
                                        <?= e($subject['object_class']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= e(statusBadgeClass($subject['status'])) ?>">
                                        <?= e($subject['status']) ?>
                                    </span>
                                </td>
                                <td class="scp-description-cell"><?= e(excerpt($subject['description'])) ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Actions for <?= e($subject['scp_number']) ?>">
                                        <a href="<?= e(appUrl('pages/view.php?id=' . $subject['id'])) ?>" class="btn btn-outline-light" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= e(appUrl('pages/edit.php?id=' . $subject['id'])) ?>" class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= e(appUrl('pages/delete.php?id=' . $subject['id'])) ?>" class="btn btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-lg-none">
        <div class="row g-3">
            <?php foreach ($subjects as $subject): ?>
                <div class="col-12">
                    <div class="scp-card card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h2 class="h5 mb-0">
                                    <a href="<?= e(appUrl('pages/view.php?id=' . $subject['id'])) ?>" class="scp-link">
                                        <?= e($subject['scp_number']) ?>
                                    </a>
                                </h2>
                                <span class="badge <?= e(objectClassBadgeClass($subject['object_class'])) ?>">
                                    <?= e($subject['object_class']) ?>
                                </span>
                            </div>
                            <p class="mb-2">
                                <span class="badge <?= e(statusBadgeClass($subject['status'])) ?>"><?= e($subject['status']) ?></span>
                            </p>
                            <p class="text-muted small mb-3"><?= e(excerpt($subject['description'], 120)) ?></p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?= e(appUrl('pages/view.php?id=' . $subject['id'])) ?>" class="btn btn-sm btn-outline-light">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a href="<?= e(appUrl('pages/edit.php?id=' . $subject['id'])) ?>" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <a href="<?= e(appUrl('pages/delete.php?id=' . $subject['id'])) ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <p class="text-muted small mt-3 mb-0">
        <i class="bi bi-database me-1"></i><?= count($subjects) ?> record<?= count($subjects) === 1 ? '' : 's' ?> loaded from database.
    </p>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
