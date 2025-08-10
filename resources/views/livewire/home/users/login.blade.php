@section('title', 'ورود')
<div>

    <div id="main">
        <div class="col-lg-4 col-md-6 col-xs-12 mx-auto">
            <div class="account-box">
                <a href="{{ route('home') }}" class="logo-account"><img src="{{ asset('Frontend/img/logo.svg') }}" alt="logo"></a>
                <span class="account-head-line">ورود</span>
                <div class="content-account">

                    <form id="login" wire:submit.prevent="loginForm">
                        @include('errors.error')
                        <label for="mobile">شماره موبایل:</label>
                        <input type="text" id="mobile" wire:model.defer="mobile" class="input-email-account" placeholder="">
                        <label for="password">رمز عبور:</label>
                        <input type="password" id="password" wire:model.defer="password" class="input-password" placeholder="">
                        <div class="parent-btn">
                            <button type="submit" class="dk-btn dk-btn-info">ورود<i class="fa fa-sign-in sign-in"></i></button>
                        </div>

                        <a href="{{ route('forget.password') }}" class="account-link-password">رمز عبور خود را فراموش کرده ام</a>

                        <div class="form-auth-row">
                            <label for="remember" class="ui-checkbox">
                                <input type="checkbox" value="1" name="login" checked="" id="remember">
                                <span class="ui-checkbox-check"></span>
                            </label>
                            <label for="remember" class="remember-me">مرا به خاطر داشته باش</label>
                        </div>
                    </form>

                </div>
                <div class="account-footer">
                    <span>کاربر جدید هستید؟</span>
                    <a href="{{ route('register') }}" class="btn-link-register">ثبت‌نام</a>
                </div>
            </div>
        </div>
    </div>

</div>
