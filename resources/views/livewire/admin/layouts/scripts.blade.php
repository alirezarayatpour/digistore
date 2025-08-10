<!-- Must needed plugins to the run this Template -->
<script src="{{ asset('Backend/js/jquery.min.js') }}"></script>
<script src="{{ asset('Backend/js/popper.min.js') }}"></script>
<script src="{{ asset('Backend/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('Backend/js/bundle.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/date-time.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/setting.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/fullscreen.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/bootstrap-growl.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/summernote.min.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/summernote-active.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/notification-active.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/peity.min.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/peity-demo.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/gauge.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/serial.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/light.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/ammap.min.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/worldlow.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/radar.js') }}"></script>
<script src="{{ asset('Backend/js/default-assets/dashboard-2.js') }}"></script>
<script src="{{ asset('Backend/js/MaxLength.min.js') }}"></script>
<script src="{{ asset('Backend/js/tinymce.min.js') }}"></script>
<script src="{{ asset('Backend/plugins/select2/js/select2.full.min.js') }}"></script>

<!-- Active JS -->
<script src="{{ asset('Backend/js/default-assets/active.js') }}"></script>

<script src="http://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ! Toast
    const Toast = Swal.mixin({
        toast: true,
        position: "top",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });
    document.addEventListener('livewire:init', () => {
        Livewire.on('toast', ([type, message]) => {
            Toast.fire({
                icon: type,
                title: message,
            });
        });
    });

    // ProgressBar
    document.addEventListener('livewire:init', () => {
            let progressSection = document.querySelector('#progress-section'),
                progressBar = document.querySelector('.progress-bar');

            document.addEventListener('livewire-upload-start', () => {
                console.log('شروع بارگذاری');
                progressSection.style.display = 'flex';
            });

            document.addEventListener('livewire-upload-finish', () => {
                console.log('اتمام بارگذاری');
                progressSection.style.display = 'none';
            });

            document.addEventListener('livewire-upload-error', () => {
                console.log('خطا در بارگذاری');
                progressSection.style.display = 'none';
            });

            document.addEventListener('livewire-upload-progress', (event) => {
                console.log(`${event.detail.progress}`);
                progressBar.style.width = `${event.detail.progress}%`;
                progressBar.textContent = `${event.detail.progress}%`;
            });

        });

    // Confirm Delete Record
    window.addEventListener('show-delete-confirmation', event => {
        Swal.fire({
            title: "آیا مطمئن هستید؟",
            text: "این رکورد حذف خواهد شد!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "حذف کن",
            cancelButtonText: "لغو"
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('deleteConfirmed');
                    Swal.fire({
                        title: "حذف شد!",
                        text: "رکورد شما حذف شد",
                        icon: "success",
                        confirmButtonText: "باشه",
                    });
                }
        });
    });
</script>

<livewire:scripts />
@yield('scripts')
