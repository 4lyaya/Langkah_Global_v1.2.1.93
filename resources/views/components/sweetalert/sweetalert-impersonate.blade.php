@if (session('impersonating'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'info',
                title: 'Impersonation Mode Active',
                html: `
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="fas fa-user-secret text-4xl text-blue-500 mb-2"></i>
                        </div>
                        <p class="text-gray-600 mb-2">You are currently viewing as:</p>
                        <p class="font-semibold text-lg text-gray-800">{{ session('impersonating')->name }}</p>
                        <p class="text-sm text-gray-500">@{{ session('impersonating') - > username }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ session('impersonating')->email }}</p>

                        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-2"></i>
                                <div class="text-sm text-yellow-700">
                                    <strong>Note:</strong> All actions will be performed as this user.
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                position: 'top',
                showConfirmButton: true,
                showCancelButton: true,
                confirmButtonText: 'Continue Impersonating',
                cancelButtonText: 'Stop Impersonating',
                confirmButtonColor: '#A855F7',
                cancelButtonColor: '#6b7280',
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup impersonate-popup',
                    title: 'sweetalert-title impersonate-title',
                    htmlContainer: 'sweetalert-html-container impersonate-html',
                    confirmButton: 'sweetalert-confirm-btn impersonate-confirm',
                    cancelButton: 'sweetalert-cancel-btn impersonate-cancel'
                }
            }).then((result) => {
                if (result.dismiss === Swal.DismissReason.cancel) {
                    // User clicked "Stop Impersonating"
                    window.location.href = '{{ route('admin.impersonate.stop') }}';
                }
            });
        });
    </script>
@endif

@if (session('impersonate_success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Impersonation Started',
                html: `
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-check text-3xl text-green-500"></i>
                        </div>
                        <p class="text-gray-600">You are now viewing as:</p>
                        <p class="font-semibold text-lg text-gray-800">{{ session('impersonate_success')->name }}</p>
                        <p class="text-sm text-gray-500 mt-1">@{{ session('impersonate_success') - > username }}</p>
                    </div>
                `,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup impersonate-toast',
                    title: 'sweetalert-title',
                    htmlContainer: 'sweetalert-html-container'
                }
            });
        });
    </script>
@endif

@if (session('impersonate_stopped'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Impersonation Stopped',
                html: `
                    <div class="text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-shield text-3xl text-blue-500"></i>
                        </div>
                        <p class="text-gray-600">You are now back to your admin account.</p>
                        <p class="font-semibold text-lg text-gray-800">{{ auth()->user()->name }}</p>
                    </div>
                `,
                position: 'center',
                showConfirmButton: true,
                confirmButtonText: 'Continue',
                confirmButtonColor: '#3b82f6',
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    htmlContainer: 'sweetalert-html-container',
                    confirmButton: 'sweetalert-confirm-btn'
                }
            });
        });
    </script>
@endif
