<!doctype html>
<html lang="en">

<head>
    @include('livewire.admin.layouts.head')
    <!-- Title -->
    <title>@yield('title') | پنل مدیریت</title>

</head>
@php
    $verta = new Verta();
    $verta = $verta->format('%d %B %Y');
    $user = \Auth::user();
@endphp
<body>


<!-- ======================================
******* Page Wrapper Area Start **********
======================================= -->
<div class="ecaps-page-wrapper">
    <!-- Sidemenu Area -->
    @include('livewire.admin.layouts.sidebar')

    <!-- Page Content -->
    <div class="ecaps-page-content">
        <!-- Top Header Area -->
        @include('livewire.admin.layouts.header')

        <!-- Main Content Area -->
        <div class="main-content">
            @include('livewire.admin.layouts.breadcrump')
            @yield('content')
        </div>

    </div>
</div>

<!-- ======================================
********* Page Wrapper Area End ***********
======================================= -->

@include('livewire.admin.layouts.scripts')
</body>
</html>
