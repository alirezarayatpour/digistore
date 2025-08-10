@section('title', 'ثبت نام')
<div>

    <div id="main">
        <div class="col-lg-4 col-md-6 col-xs-12 mx-auto">
            <div class="account-box">
                <a href="{{ route('home') }}" class="logo-account"><img src="{{ asset('Frontend/img/logo.svg') }}" alt="logo"></a>
                <span class="account-head-line">ثبت نام</span>
                <div class="content-account">
                    <form role="form" wire:submit.prevent="registerForm" novalidate="novalidate">
                        @include('errors.error')
                        <hr>
                        <label for="name">نام و نام خانوادگی:</label>
                        <input type="text" id="name" wire:model.defer="name" class="input-email-account" placeholder="">
                        <label for="mobile">شماره موبایل:</label>
                        <input type="text" id="mobile" wire:model.defer="mobile" class="input-email-account" placeholder="">
                        <label for="password">رمز عبور:</label>
                        <input type="password" id="password" wire:model.defer="password" class="input-password" placeholder="">
                        <label for="password_confirmation">تکرار رمز عبور:</label>
                        <input type="password" id="password_confirmation" wire:model.defer="password_confirmation" class="input-password" placeholder="">

                        <div class="parent-btn">
                            <button class="dk-btn dk-btn-info" type="submit">ثبت نام<i class="mdi mdi-account-plus-outline sign-in"></i></button>
                        </div>
                        <div class="form-auth-row">
                            <label for="remember" class="ui-checkbox">
                                <input type="checkbox" value="1" name="login" checked="" id="remember">
                                <span class="ui-checkbox-check"></span>
                            </label>
                            <label for="remember" class="remember-me"><a href="#">حریم خصوصی</a> و <a href="#">شرایط
                                    قوانین</a>استفاده از سرویس های سایت دیجی‌استور را مطالعه نموده و با کلیه موارد آن موافقم.</label>
                        </div>
                    </form>
                </div>

                <div class="account-footer">
                    <span>قبلا در دیجی‌استور ثبت‌نام کرده‌اید؟</span>
                    <a href="{{ route('login') }}" class="btn-link-register">وارد شویــد</a>
                </div>
            </div>
        </div>
    </div>

</div>
