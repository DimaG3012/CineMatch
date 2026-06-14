/**
 * Кинолог — Основные скрипты
 * Bootstrap 5.3.8 уже подключён через CDN
 */

document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss flash alerts after 4 seconds
    const alerts = document.querySelectorAll('.alert.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 4000);
    });

    // Confirm delete forms
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // Range input live value display
    document.querySelectorAll('input[type="range"]').forEach(function (input) {
        const display = document.getElementById(input.id + 'Value');
        if (display) {
            input.addEventListener('input', function () {
                display.textContent = this.value;
            });
        }
    });

    // Poster preview on file input change
    const posterInput = document.querySelector('input[name="poster"]');
    if (posterInput) {
        posterInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    let preview = document.getElementById('poster-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.id = 'poster-preview';
                        preview.className = 'rounded-2 mt-2';
                        preview.style.height = '120px';
                        posterInput.parentNode.appendChild(preview);
                    }
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Highlight active nav link
    const currentPath = window.location.pathname;
    document.querySelectorAll('.navbar-nav .nav-link').forEach(function (link) {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

});
