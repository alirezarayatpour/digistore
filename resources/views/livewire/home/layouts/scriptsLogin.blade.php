<!-- Script -->
<script src="{{ asset('Auth/js/jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('Auth/js/bootstrap.js') }}"></script>
<script src="{{ asset('Auth/js/countdown.min.js') }}"></script>
<script src="{{ asset('Auth/js/main.js') }}"></script>
<script src="{{ asset('Auth/js/alpine.min.js') }}"></script>
<script src="http://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Toast
    const Toast = Swal.mixin({
        toast: true,
        position: "top",
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    window.addEventListener('livewire:init', () => {
        Livewire.on('toast', ([type, message]) => {
            Toast.fire({
                icon: type,
                title: message,
            });
        });
    });


    $(document).ready(function() {
        $('*').persiaNumber();
    });

    // Resend Smd
</script>
<!-- Script -->

<livewire:scripts />
