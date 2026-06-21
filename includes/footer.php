    </main>

    <footer class="scp-footer mt-auto">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0">
                        <strong>SCP Foundation Database</strong><br>
                        <small class="text-muted">Authorized personnel only.</small>
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <small>
                            <?php if (defined('STUDENT_NAME') && defined('STUDENT_ID')): ?>
                                <?= e(STUDENT_NAME) ?> &middot; <?= e(STUDENT_ID) ?>
                            <?php endif; ?>
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(appUrl('assets/js/app.js')) ?>"></script>
</body>
</html>
