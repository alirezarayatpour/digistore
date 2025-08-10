<html lang="fa" dir="rtl">
<head>
    @include('livewire.home.layouts.headLogin')
    <!-- Title -->
    <title>@yield('title') | دیجی کالا</title>
</head>
<body>

    {{ $slot }}

    @include('livewire.home.layouts.scriptsLogin')
</body>
</html>
