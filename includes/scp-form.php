<?php

function renderScpForm(array $values, array $errors, string $submitLabel, bool $isEdit = false): void
{
    $fieldError = static function (string $field) use ($errors): string {
        return isset($errors[$field]) ? ' is-invalid' : '';
    };

    $errorMessage = static function (string $field) use ($errors): void {
        if (isset($errors[$field])) {
            echo '<div class="invalid-feedback">' . e($errors[$field]) . '</div>';
        }
    };
    ?>
    <div class="row g-3">
        <div class="col-md-4">
            <label for="scp_number" class="form-label">SCP Number <span class="text-danger">*</span></label>
            <input
                type="text"
                class="form-control scp-input<?= $fieldError('scp_number') ?>"
                id="scp_number"
                name="scp_number"
                value="<?= e($values['scp_number']) ?>"
                placeholder="SCP-173"
                required
                <?= $isEdit ? 'readonly' : '' ?>
            >
            <?php $errorMessage('scp_number'); ?>
            <?php if ($isEdit): ?>
                <div class="form-text">SCP number cannot be changed after creation.</div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label for="object_class" class="form-label">Object Class <span class="text-danger">*</span></label>
            <select class="form-select scp-input<?= $fieldError('object_class') ?>" id="object_class" name="object_class" required>
                <option value="">Select class...</option>
                <?php foreach (allowedObjectClasses() as $class): ?>
                    <option value="<?= e($class) ?>" <?= $values['object_class'] === $class ? 'selected' : '' ?>>
                        <?= e($class) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $errorMessage('object_class'); ?>
        </div>

        <div class="col-md-4">
            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select scp-input<?= $fieldError('status') ?>" id="status" name="status" required>
                <?php foreach (allowedStatuses() as $status): ?>
                    <option value="<?= e($status) ?>" <?= $values['status'] === $status ? 'selected' : '' ?>>
                        <?= e($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $errorMessage('status'); ?>
        </div>

        <div class="col-12">
            <label for="image_url" class="form-label">Image URL or Path</label>
            <input
                type="text"
                class="form-control scp-input<?= $fieldError('image_url') ?>"
                id="image_url"
                name="image_url"
                value="<?= e($values['image_url']) ?>"
                placeholder="assets/images/scp/scp-173.svg"
            >
            <?php $errorMessage('image_url'); ?>
            <div class="form-text">Use a relative path (e.g. assets/images/scp/scp-173.svg) or a full URL.</div>
        </div>

        <div class="col-12">
            <label for="containment_procedures" class="form-label">Special Containment Procedures <span class="text-danger">*</span></label>
            <textarea
                class="form-control scp-input<?= $fieldError('containment_procedures') ?>"
                id="containment_procedures"
                name="containment_procedures"
                rows="6"
                required
            ><?= e($values['containment_procedures']) ?></textarea>
            <?php $errorMessage('containment_procedures'); ?>
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
            <textarea
                class="form-control scp-input<?= $fieldError('description') ?>"
                id="description"
                name="description"
                rows="8"
                required
            ><?= e($values['description']) ?></textarea>
            <?php $errorMessage('description'); ?>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-scp-primary">
            <i class="bi bi-save me-1"></i><?= e($submitLabel) ?>
        </button>
        <a href="<?= e(appUrl('pages/list.php')) ?>" class="btn btn-outline-light">Cancel</a>
    </div>
    <?php
}
