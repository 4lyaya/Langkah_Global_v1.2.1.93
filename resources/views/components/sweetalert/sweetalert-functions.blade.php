<script>
    // SweetAlert Helper Functions
    const SweetAlert = {
        // Success Alert
        success: function(message, title = 'Success!') {
            return Swal.fire({
                icon: 'success',
                title: title,
                text: message,
                toast: this.isMobile() ? false : true,
                position: this.isMobile() ? 'center' : 'top-end',
                showConfirmButton: this.isMobile(),
                timer: this.isMobile() ? null : 3000,
                timerProgressBar: true,
                customClass: this.getCustomClasses(),
                background: '#ffffff'
            });
        },

        // Error Alert
        error: function(message, title = 'Error!') {
            return Swal.fire({
                icon: 'error',
                title: title,
                text: message,
                position: 'center',
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626',
                customClass: this.getCustomClasses(),
                background: '#ffffff'
            });
        },

        // Warning Alert
        warning: function(message, title = 'Warning!') {
            return Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                toast: this.isMobile() ? false : true,
                position: this.isMobile() ? 'center' : 'top-end',
                showConfirmButton: this.isMobile(),
                timer: this.isMobile() ? null : 4000,
                timerProgressBar: true,
                customClass: this.getCustomClasses(),
                background: '#ffffff'
            });
        },

        // Info Alert
        info: function(message, title = 'Information') {
            return Swal.fire({
                icon: 'info',
                title: title,
                text: message,
                toast: this.isMobile() ? false : true,
                position: this.isMobile() ? 'center' : 'top-end',
                showConfirmButton: this.isMobile(),
                timer: this.isMobile() ? null : 3000,
                timerProgressBar: true,
                customClass: this.getCustomClasses(),
                background: '#ffffff'
            });
        },

        // Confirm Dialog
        confirm: function(message, title = 'Are you sure?') {
            return Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                customClass: this.getCustomClasses(),
                background: '#ffffff',
                reverseButtons: true
            });
        },

        // Delete Confirmation
        delete: function(message = 'This action cannot be undone!', title = 'Are you sure?') {
            return Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                customClass: this.getCustomClasses(),
                background: '#ffffff',
                reverseButtons: true
            });
        },

        // Input Dialog
        prompt: function(title, inputLabel, inputValue = '') {
            return Swal.fire({
                title: title,
                input: 'text',
                inputLabel: inputLabel,
                inputValue: inputValue,
                showCancelButton: true,
                confirmButtonText: 'Submit',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                customClass: this.getCustomClasses(),
                background: '#ffffff',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter a value!';
                    }
                }
            });
        },

        // Loading Alert
        loading: function(title = 'Loading...') {
            return Swal.fire({
                title: title,
                allowEscapeKey: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
                customClass: this.getCustomClasses(),
                background: '#ffffff'
            });
        },

        // Close All Alerts
        close: function() {
            Swal.close();
        },

        // Utility: Check if mobile device
        isMobile: function() {
            return window.innerWidth <= 768;
        },

        // Get responsive custom classes
        getCustomClasses: function() {
            return {
                popup: 'sweetalert-popup',
                title: 'sweetalert-title',
                icon: 'sweetalert-icon',
                confirmButton: 'sweetalert-confirm-btn',
                cancelButton: 'sweetalert-cancel-btn',
                htmlContainer: 'sweetalert-html-container'
            };
        },

        // Auto-dismiss notifications
        autoDismiss: function(message, type = 'success', duration = 3000) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: duration,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                },
                customClass: this.getCustomClasses(),
                background: '#ffffff'
            });

            Toast.fire({
                icon: type,
                title: message
            });
        }
    };

    // Global helper for quick access
    window.showAlert = SweetAlert;
    window.showConfirm = SweetAlert.confirm;
    window.showDelete = SweetAlert.delete;
    window.showLoading = SweetAlert.loading;

    // Handle page transitions with SweetAlert
    document.addEventListener('DOMContentLoaded', function() {
        // Close any open SweetAlerts when navigating away
        window.addEventListener('beforeunload', function() {
            SweetAlert.close();
        });

        // Handle form submissions with SweetAlert
        const forms = document.querySelectorAll('form[data-sweetalert]');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const alertType = this.getAttribute('data-sweetalert');

                if (alertType === 'confirm') {
                    e.preventDefault();
                    SweetAlert.confirm('Are you sure you want to submit this form?')
                        .then((result) => {
                            if (result.isConfirmed) {
                                this.submit();
                            }
                        });
                }
            });
        });

        // Handle delete buttons
        const deleteButtons = document.querySelectorAll('[data-sweetalert-delete]');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const message = this.getAttribute('data-sweetalert-delete') ||
                    'This action cannot be undone!';

                SweetAlert.delete(message)
                    .then((result) => {
                        if (result.isConfirmed) {
                            if (this.href) {
                                window.location.href = this.href;
                            } else if (this.form) {
                                this.form.submit();
                            }
                        }
                    });
            });
        });
    });

    // Responsive window resize handler
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            // Re-initialize SweetAlert responsive settings on resize
            if (window.Swal && window.Swal.getContainer()) {
                const container = window.Swal.getContainer();
                container.classList.toggle('mobile-view', SweetAlert.isMobile());
            }
        }, 250);
    });
</script>
