<style>
    .swal2-container.swal2-top-end {
        top: 72px !important;
        right: 18px !important;
        z-index: 99999 !important;
    }

    .swal2-popup.swal2-toast.erp-toast {
        background: linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%) !important;
        color: #F8FAFC !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-left: 4px solid #FD5523 !important;
        border-radius: 10px !important;
        padding: 0.65rem 0.95rem !important;
        box-shadow: 0 12px 32px rgba(4, 30, 37, 0.32) !important;
        min-width: 280px !important;
        max-width: 400px !important;
        align-items: center !important;
        overflow: hidden !important;
    }

    .swal2-popup.swal2-toast.erp-toast:has(.swal2-success) {
        border-left-color: #10B981 !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-error) {
        border-left-color: #EF4444 !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-warning) {
        border-left-color: #F59E0B !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-info) {
        border-left-color: #38BDF8 !important;
    }

    .swal2-popup.swal2-toast.erp-toast .swal2-title {
        color: #FFFFFF !important;
        font-family: 'Plus Jakarta Sans', 'Public Sans', sans-serif !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        margin: 0 0.5rem !important;
        line-height: 1.35 !important;
    }

    .swal2-popup.swal2-toast.erp-toast .swal2-icon {
        transform: scale(0.72) !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
    }

    .swal2-popup.swal2-toast.erp-toast .swal2-close {
        color: #94A3B8 !important;
        font-size: 1.15rem !important;
        box-shadow: none !important;
        transition: color 0.15s ease !important;
    }
    .swal2-popup.swal2-toast.erp-toast .swal2-close:hover {
        color: #FFFFFF !important;
    }

    .swal2-popup.swal2-toast.erp-toast .swal2-timer-progress-bar-container {
        height: 3px !important;
        background: rgba(255, 255, 255, 0.08) !important;
    }
    .swal2-popup.swal2-toast.erp-toast .swal2-timer-progress-bar {
        background: #FD5523 !important;
        height: 3px !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-success) .swal2-timer-progress-bar {
        background: #10B981 !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-error) .swal2-timer-progress-bar {
        background: #EF4444 !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-warning) .swal2-timer-progress-bar {
        background: #F59E0B !important;
    }
    .swal2-popup.swal2-toast.erp-toast:has(.swal2-info) .swal2-timer-progress-bar {
        background: #38BDF8 !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        showCloseButton: true,
        timer: 4500,
        timerProgressBar: true,
        customClass: {
            popup: 'erp-toast'
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })
    function setFlesh(status, message = '') {
        Toast.fire({
            icon: status,
            title: message
        })
    }
</script>
@if(Session::has('success'))
<script>
    Toast.fire({
        icon: 'success',
        title: "{{ !empty(Session::get('message')) ? Session::get('message') :Session::get('success') }}"
    })
</script>
@endif
@if(Session::has('error'))
<script>
    Toast.fire({
        icon: 'error',
        title: "{{ !empty(Session::get('message')) ? Session::get('message') :Session::get('error') }}"
    })
</script>
@endif
@if(Session::has('warning'))
<script>
    Toast.fire({
        icon: 'warning',
        title: "{{ !empty(Session::get('message')) ? Session::get('message') :Session::get('warning') }}"
    })
</script>
@endif
@if($errors->any())
<script>
    var errors = @json($errors->all());
    errors.forEach(function(err) {
        Toast.fire({
            icon: 'error',
            title: err
        });
    });
</script>
@endif
