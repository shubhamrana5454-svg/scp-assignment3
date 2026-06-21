<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/scp-form.php';

$pageTitle = 'Add SCP Subject';
$activePage = 'create';

$values = [
    'scp_number'             => '',
    'object_class'           => '',
    'containment_procedures' => '',
    'description'            => '',
    'image_url'              => '',
    'status'                 => 'Active',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateScpInput($_POST);
    $values = $validation['data'];
    $errors = $validation['errors'];

    if ($errors === []) {
        try {
            createScpSubject($values);
            setFlash('success', $values['scp_number'] . ' has been successfully added to the database.');
            redirect('pages/list.php');
        } catch (PDOException $exception) {
            setFlash('error', 'Failed to create the SCP subject. Please try again.');
        }
    } else {
        setFlash('error', 'Please correct the highlighted errors before submitting.');
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="scp-card card">
            <div class="card-header scp-card-header">
                <h2 class="h4 mb-0">New SCP Subject Entry</h2>
            </div>
            <div class="card-body">
                <form method="post" action="<?= e(appUrl('pages/create.php')) ?>" novalidate>
                    <?php renderScpForm($values, $errors, 'Create Subject'); ?>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
