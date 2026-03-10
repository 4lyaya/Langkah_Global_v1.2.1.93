@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '{{ session('success') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    icon: 'sweetalert-icon'
                },
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: '{{ session('error') }}',
                toast: false,
                position: 'center',
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626',
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    icon: 'sweetalert-icon',
                    confirmButton: 'sweetalert-confirm-btn'
                }
            });
        });
    </script>
@endif

@if (session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'warning',
                title: '{{ session('warning') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    icon: 'sweetalert-icon'
                }
            });
        });
    </script>
@endif

@if (session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'info',
                title: '{{ session('info') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    icon: 'sweetalert-icon'
                }
            });
        });
    </script>
@endif

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                position: 'center',
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc2626',
                background: '#ffffff',
                customClass: {
                    popup: 'sweetalert-popup',
                    title: 'sweetalert-title',
                    icon: 'sweetalert-icon',
                    confirmButton: 'sweetalert-confirm-btn',
                    htmlContainer: 'sweetalert-html-container'
                }
            });
        });
    </script>
@endif

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Base SweetAlert Styles */
    .swal2-popup {
        border-radius: 12px !important;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }

    /* Custom Popup Class */
    .sweetalert-popup {
        width: auto !important;
        max-width: 90vw !important;
        padding: 1.5rem !important;
    }

    /* Title Styling */
    .sweetalert-title {
        font-size: 1.25rem !important;
        font-weight: 600 !important;
        color: #1f2937 !important;
        line-height: 1.4 !important;
        margin: 0 0 0.5rem 0 !important;
        text-align: center !important;
    }

    /* Icon Styling */
    .sweetalert-icon {
        width: 60px !important;
        height: 60px !important;
        margin: 0 auto 1rem auto !important;
    }

    /* Confirm Button */
    .sweetalert-confirm-btn {
        border-radius: 8px !important;
        padding: 0.75rem 2rem !important;
        font-weight: 600 !important;
        font-size: 1rem !important;
        transition: all 0.2s ease-in-out !important;
        border: none !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important;
    }

    .sweetalert-confirm-btn:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
    }

    .sweetalert-confirm-btn:active {
        transform: translateY(0) !important;
    }

    /* HTML Container for Error Messages */
    .sweetalert-html-container {
        font-size: 1rem !important;
        color: #6b7280 !important;
        line-height: 1.5 !important;
        text-align: left !important;
        margin: 1rem 0 0 0 !important;
        max-height: 50vh !important;
        overflow-y: auto !important;
    }

    /* Toast Specific Styles */
    .swal2-toast {
        border-radius: 8px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        padding: 1rem 1.5rem !important;
        min-height: auto !important;
    }

    .swal2-toast .sweetalert-title {
        font-size: 1rem !important;
        margin: 0 !important;
    }

    .swal2-toast .sweetalert-icon {
        width: 32px !important;
        height: 32px !important;
        margin: 0 0.75rem 0 0 !important;
    }

    /* Progress Bar */
    .swal2-timer-progress-bar {
        background: rgba(59, 130, 246, 0.4) !important;
    }

    /* Mobile First Responsive Design */
    @media (max-width: 640px) {
        .swal2-popup {
            margin: 1rem !important;
            width: calc(100vw - 2rem) !important;
            max-width: calc(100vw - 2rem) !important;
            padding: 1.25rem !important;
        }

        .sweetalert-title {
            font-size: 1.125rem !important;
        }

        .sweetalert-icon {
            width: 50px !important;
            height: 50px !important;
            margin-bottom: 0.75rem !important;
        }

        .sweetalert-confirm-btn {
            width: 100% !important;
            padding: 0.875rem 2rem !important;
            font-size: 1.125rem !important;
        }

        .sweetalert-html-container {
            font-size: 0.95rem !important;
            max-height: 40vh !important;
        }

        /* Mobile Toast */
        .swal2-toast {
            margin: 0.5rem !important;
            width: calc(100vw - 1rem) !important;
            max-width: 400px !important;
        }

        .swal2-toast .sweetalert-title {
            font-size: 0.95rem !important;
        }
    }

    /* Tablet Styles */
    @media (min-width: 641px) and (max-width: 1024px) {
        .swal2-popup {
            max-width: 500px !important;
            padding: 2rem !important;
        }

        .sweetalert-title {
            font-size: 1.375rem !important;
        }

        .sweetalert-icon {
            width: 70px !important;
            height: 70px !important;
        }
    }

    /* Desktop Styles */
    @media (min-width: 1025px) {
        .swal2-popup {
            max-width: 600px !important;
            padding: 2.5rem !important;
        }

        .sweetalert-title {
            font-size: 1.5rem !important;
        }

        .sweetalert-icon {
            width: 80px !important;
            height: 80px !important;
        }
    }

    /* Landscape Mobile Optimization */
    @media (max-height: 500px) and (orientation: landscape) {
        .swal2-popup {
            max-height: 90vh !important;
            overflow-y: auto !important;
            padding: 1rem !important;
        }

        .sweetalert-icon {
            width: 40px !important;
            height: 40px !important;
            margin-bottom: 0.5rem !important;
        }

        .sweetalert-title {
            font-size: 1rem !important;
            margin-bottom: 0.25rem !important;
        }

        .sweetalert-html-container {
            max-height: 30vh !important;
            font-size: 0.9rem !important;
        }
    }

    /* High DPI Screens */
    @media (-webkit-min-device-pixel-ratio: 2),
    (min-resolution: 192dpi) {
        .sweetalert-icon {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }
    }

    /* Reduced Motion Support */
    @media (prefers-reduced-motion: reduce) {

        .swal2-popup,
        .sweetalert-confirm-btn {
            transition: none !important;
        }

        .sweetalert-confirm-btn:hover {
            transform: none !important;
        }
    }

    /* Print Styles */
    @media print {
        .swal2-container {
            display: none !important;
        }
    }
</style>
