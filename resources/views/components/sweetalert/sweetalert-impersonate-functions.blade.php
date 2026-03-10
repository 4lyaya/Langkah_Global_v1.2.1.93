<script>
    // Impersonate SweetAlert Functions
    const ImpersonateAlert = {
        // Confirm impersonation
        confirmImpersonate: function(user) {
            return Swal.fire({
                icon: 'question',
                title: 'Impersonate User?',
                html: `
                <div class="text-left">
                    <p class="text-gray-600 mb-3">You are about to impersonate:</p>
                    <div class="bg-gray-50 p-3 rounded-lg mb-3">
                        <div class="flex items-center space-x-3">
                            <img src="${user.profile_photo_url}" alt="${user.name}" 
                                 class="w-10 h-10 rounded-full border-2 border-gray-200">
                            <div>
                                <p class="font-semibold text-gray-800">${user.name}</p>
                                <p class="text-sm text-gray-500">@${user.username}</p>
                                <p class="text-xs text-gray-400">${user.email}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5 mr-2"></i>
                            <div class="text-sm text-yellow-700">
                                <strong>Warning:</strong> You will be able to perform actions as this user. 
                                All activities will be logged under their account.
                            </div>
                        </div>
                    </div>
                </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Yes, Impersonate',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#A855F7',
                cancelButtonColor: '#6b7280',
                reverseButtons: true,
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup impersonate-confirm-popup',
                    title: 'sweetalert-title',
                    htmlContainer: 'sweetalert-html-container',
                    confirmButton: 'sweetalert-confirm-btn impersonate-confirm',
                    cancelButton: 'sweetalert-cancel-btn'
                }
            });
        },

        // Stop impersonation confirmation
        confirmStopImpersonation: function() {
            return Swal.fire({
                icon: 'question',
                title: 'Stop Impersonating?',
                html: `
                <div class="text-center">
                    <div class="mb-4">
                        <i class="fas fa-user-shield text-3xl text-blue-500"></i>
                    </div>
                    <p class="text-gray-600">Are you sure you want to stop impersonating and return to your admin account?</p>
                </div>
            `,
                showCancelButton: true,
                confirmButtonText: 'Yes, Stop Impersonating',
                cancelButtonText: 'Continue Impersonating',
                confirmButtonColor: '#9333EA',
                cancelButtonColor: '#6b7280',
                reverseButtons: true,
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    htmlContainer: 'sweetalert-html-container',
                    confirmButton: 'sweetalert-confirm-btn',
                    cancelButton: 'sweetalert-cancel-btn'
                }
            });
        }
    };

    // Global access
    window.ImpersonateAlert = ImpersonateAlert;

    // Handle impersonation forms
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Impersonate script loaded');

        // Handle Stop Impersonate buttons - FIXED VERSION
        const stopImpersonateButtons = document.querySelectorAll('[data-stop-impersonate]');
        console.log('Found stop buttons:', stopImpersonateButtons.length);

        stopImpersonateButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Stop impersonate clicked');

                ImpersonateAlert.confirmStopImpersonation().then((result) => {
                    if (result.isConfirmed) {
                        console.log('User confirmed stop impersonation');
                        // Find the form and submit it
                        const form = this.closest('form');
                        if (form) {
                            form.submit();
                        } else {
                            // Fallback: redirect to stop route
                            window.location.href =
                                '{{ route('admin.impersonate.stop') }}';
                        }
                    }
                });
            });
        });

        // Handle Impersonate forms - FIXED VERSION
        const impersonateForms = document.querySelectorAll('.impersonate-form');
        console.log('Found impersonate forms:', impersonateForms.length);

        impersonateForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const userName = this.getAttribute('data-user-name');
                const userUsername = this.getAttribute('data-user-username');
                const userEmail = this.getAttribute('data-user-email');
                const userPhoto = this.getAttribute('data-user-photo') ||
                    '/images/default-avatar.png';

                const user = {
                    name: userName,
                    username: userUsername,
                    email: userEmail,
                    profile_photo_url: userPhoto
                };

                console.log('Impersonating user:', user);

                ImpersonateAlert.confirmImpersonate(user).then((result) => {
                    if (result.isConfirmed) {
                        console.log('User confirmed impersonation');
                        // Show loading state on the button
                        const submitButton = this.querySelector(
                            'button[type="submit"]');
                        const originalHTML = submitButton.innerHTML;
                        submitButton.innerHTML =
                            '<i class="fas fa-spinner fa-spin"></i>';
                        submitButton.disabled = true;

                        // Submit the form after a short delay to show loading state
                        setTimeout(() => {
                            this.submit();
                        }, 500);
                    }
                });
            });
        });

        // Simple version for backward compatibility
        const simpleImpersonateForms = document.querySelectorAll('form[onsubmit*="confirmImpersonation"]');
        simpleImpersonateForms.forEach(form => {
            const originalOnSubmit = form.onsubmit;
            form.onsubmit = null;

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const userName = this.querySelector('button[type="submit"]')?.getAttribute(
                        'data-user-name') ||
                    'this user';

                if (confirm(`Are you sure you want to impersonate ${userName}?`)) {
                    this.submit();
                }
            });
        });

        // Keyboard shortcut to stop impersonation (Esc key)
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && {{ session()->has('impersonating') ? 'true' : 'false' }}) {
                ImpersonateAlert.confirmStopImpersonation().then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route('admin.impersonate.stop') }}';
                    }
                });
            }
        });
    });

    // Global function for inline onsubmit (backward compatibility)
    window.confirmImpersonation = function(userName) {
        return Swal.fire({
            icon: 'question',
            title: 'Impersonate User?',
            html: `Are you sure you want to impersonate <strong>${userName}</strong>?`,
            showCancelButton: true,
            confirmButtonText: 'Yes, Impersonate',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
        }).then((result) => {
            return result.isConfirmed;
        });
    };
</script>
