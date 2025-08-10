<html lang="fa" dir="rtl">
<head>
    <title>فروشگاه اینترنتی دیجی‌کالا</title>
    @include('livewire.home.layouts.head')
    <!-- Title -->
    <title>@yield('title') | دیجی کالا</title>
</head>
<body>

    <livewire:home.layouts.header />

    {{ $slot }}

    @include('livewire.home.layouts.scripts')

    <livewire:home.layouts.footer />
</body>
</html>
