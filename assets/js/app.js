document.addEventListener('DOMContentLoaded', function () {
    const deleteForm = document.querySelector('form[data-confirm-delete]');

    if (deleteForm) {
        deleteForm.addEventListener('submit', function (event) {
            if (!window.confirm('Are you sure you want to delete this SCP subject?')) {
                event.preventDefault();
            }
        });
    }
});
