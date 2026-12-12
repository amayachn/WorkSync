
document.addEventListener('DOMContentLoaded', function () {

    // Automatically hide success and error messages
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.4s ease';
            alert.style.opacity = '0';

            setTimeout(function () {
                alert.remove();
            }, 400);

        }, 4000);
    });

    // Confirm before deleting a task
    const deleteForms = document.querySelectorAll(
        'form[action="index.php?page=delete"]'
    );

    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm(
                'Are you sure you want to delete this task?'
            );

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

});
