document.addEventListener('DOMContentLoaded', () => {

    /**
     * Logic header hamburger menu.
     */

    const menuIcon = document.getElementById('menu-icon');
    const navbarMenu = document.getElementById('navbar-menu');

    if (menuIcon && navbarMenu) {
        menuIcon.addEventListener('click', (e) => {
            e.stopPropagation();
            navbarMenu.classList.toggle('active');
            
            // Close user menu if open when toggling navbar.

            if (userMenu) userMenu.classList.remove('active');
        });
    }

    /**
     * Logic for header dropdown menu.
     */

    /**
     * Logic for header dropdown menu.
     */

    const userMenuToggle = document.getElementById('user-menu-toggle');
    const userMenu = document.getElementById('user-menu');

    if (userMenuToggle && userMenu) {

        // Open and close the dropdown when clicking the trigger.

        userMenuToggle.addEventListener('click', (event) => {
            event.stopPropagation(); // Prevent the click from propagating to the window and closing the menu immediately.
            userMenu.classList.toggle('active');
        });


        // Close the dropdown if the user clicks anywhere outside of it.

        window.addEventListener('click', (event) => {

            // Checks if the menu is open and if the click was not inside the dropdown container.

            if (userMenu.classList.contains('active') && !userMenuToggle.contains(event.target)) {
                userMenu.classList.remove('active');
            }

        });

    }

    // Global Click Listener.

    window.addEventListener('click', (e) => {
        if (userMenu && userMenu.classList.contains('active') && !userMenuToggle.contains(e.target)) {
            userMenu.classList.remove('active');
        }
        if (navbarMenu && navbarMenu.classList.contains('active') && !menuIcon.contains(e.target) && !navbarMenu.contains(e.target)) {
            navbarMenu.classList.remove('active');
        }
    });

    /**
     * Close button functionality with fade-out animation.
     */

    document.querySelectorAll('[data-dismiss]').forEach(button => {

        button.addEventListener('click', () => {

            const selector = button.dataset.dismiss;
            const targetSelector = selector.match(/^[.#\[]/) ? selector : `.${selector}`;
            const target = button.closest(targetSelector);

            if (target) {

                target.style.transition = 'opacity 0.3s ease';
                target.style.opacity = '0';

                target.addEventListener('transitionend', () => target.remove(), { once: true });

                setTimeout(() => target.remove(), 350); 
            }

        });

    });

    /**
     * Finds all forms with the custom data attribute.
     */

    document.querySelectorAll('form[data-confirm="true"]').forEach(form => {

        form.addEventListener('submit', (event) => {

            const message = form.dataset.confirmMessage || 'Are you sure you want to perform this action?';
            
            if (!confirm(message)) {
                event.preventDefault();
            }

        });

    });

    /**
     * Toggle password visibility for input fields.
     */

    document.querySelectorAll('.aurora-password').forEach(wrapper => {

        const input = wrapper.querySelector('input[type="password"], input[type="text"]');
        const toggleButton = wrapper.querySelector('.password-toggle');

        // Show when input has focus.

        input.addEventListener('focus', function() {
            toggleButton.classList.add('visible');
        });
        
        // Hide when it loses focus and is empty.

        input.addEventListener('blur', function() {
            if (this.value.length === 0) {
                toggleButton.classList.remove('visible');
            }
        });
        
        // Keep visible if it has content.

        input.addEventListener('input', function() {
            if (this.value.length > 0) {
                toggleButton.classList.add('visible');
            }
        });

        toggleButton.addEventListener('click', function() {

            const icon = this.querySelector('span');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }

            input.focus();

        });

    });

    /**
     * Logic for image preview using data attribute.
     */

    document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {

        input.addEventListener('change', (e) => {

            const previewSelector = input.dataset.preview;
            const previewImg = document.querySelector(previewSelector);
            const file = e.target.files[0];

            if (previewImg && file && file.type.startsWith('image/')) {

                const reader = new FileReader();

                reader.onload = (ev) => {
                    previewImg.src = ev.target.result;
                    previewImg.style.opacity = '1'; 
                };

                reader.readAsDataURL(file);

            }

        });

    });

});