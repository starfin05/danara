import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.toggle-password').forEach(button => {

        button.addEventListener('click', () => {

            const input = document.getElementById(button.dataset.target);

            if (!input) return;

            const icon = button.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';

                if (icon) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }

            } else {

                input.type = 'password';

                if (icon) {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }

            }

        });

    });

});