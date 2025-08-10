@section('title', 'تغییر رمز عبور')
<div id="main">
    <div class="col-lg-4 col-md-6 col-xs-12 mx-auto">
        <div class="account-box">
            <a href="{{ route('home') }}" class="logo-account"><img src="{{ asset('Frontend/img/logo.svg') }}" alt="logo"></a>
            <span class="account-head-line text-center">تغییر رمز عبور</span>
            <div class="content-account">
                <form wire:submit.prevent='changePassword' id="password-change">
                    @include('errors.error')
                    <hr>
                    <div class="massege-light">
                        شما در حال تغییر رمز عبور برای شماره موبایل <b>{{ $user->mobile }}</b> می باشید.
                        <br>
                    </div>
                    <label for="password">رمز عبور جدید</label>
                    <input type="password" id="password" wire:model.defer='password' class="input-password" required>
                    <label for="password_confirmation">تکرار رمز عبور جدید</label>
                    <input type="password" id="password_confirmation" wire:model.defer='password_confirmation' class="input-password" required>
                    <div class="parent-btn">
                        <button class="dk-btn dk-btn-info" type="submit">
                            تغییر رمز عبور
                            <i class="fa fa-refresh sign-in"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
