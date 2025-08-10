<!-- Script -->
<script src="{{ asset('Frontend/js/jquery.js') }}"></script>
<script src="{{ asset('Frontend/js/all.js') }}"></script>
<script src="{{ asset('Frontend/js/persianumber.min.js') }}"></script>
<script src="{{ asset('Frontend/js/jalali.js') }}"></script>
<script src="{{ asset('Frontend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('Frontend/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('Frontend/js/script.js') }}"></script>

<script>
    $(document).ready(function (){
        $('*').persiaNumber();
    });

</script>
<!-- Script -->

<livewire:scripts />
@yield('scripts')
