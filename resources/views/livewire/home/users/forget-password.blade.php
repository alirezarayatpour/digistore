@section('title', 'فراموشی رمز عبور')
<div>

    <div id="main">
        <div class="col-lg-4 col-md-6 col-xs-12 mx-auto">
            <div class="account-box">
                <a href="{{ route('home') }}" class="logo-account"><img src="{{ asset('Frontend/img/logo.svg') }}" alt="logo"></a>
                <span class="account-head-line">فراموشی رمز عبور</span>
                <div class="content-account">

                    <form id="login" wire:submit.prevent="ForgetPassForm">
                        <label for="mobile">شماره موبایل:</label>
                        <input type="text" id="mobile" wire:model.defer="mobile" class="input-email-account" placeholder="">
                        <div class="parent-btn">
                            <button type="submit" class="dk-btn dk-btn-info">ارسال کد تائیدیه<i class="fa fa-sign-in sign-in"></i></button>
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
