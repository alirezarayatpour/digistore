@section('title', 'کد تائید موبایل')
<div>

    <div id="main">
        <div class="col-lg-4 col-md-6 col-xs-12 mx-auto">
            <div class="account-box">
                <a href="index.html" class="logo-account"><img src="{{ asset('Frontend/img/logo.svg') }}" alt="logo"></a>
                <div class="message-light">
                    <div class="massege-light">
                        برای شماره همراه <b>{{ $user->mobile }}</b> کد تایید ارسال گردید
                        <br>
                        <a href="#" class="form-edit-number">
                            ویرایش شماره
                        </a>
                    </div>

                    <div class="content-account">
                        <form wire:submit.prevent='verifyCode'>
                            <div class="form-account-title">کد تایید را وارد کنید</div>
                            <input type="text" id="mobile" wire:model="code" class="input-email-account text-center" maxlength="4">
                        </div>

                        <div class="parent-btn">
                            <button type="submit" class="dk-btn dk-btn-info">ثبت<i class="fa fa-sign-in sign-in"></i></button>
                        </div>
                    </form>


                    <div x-data="{show: true}" x-show="show" x-init="setTimeout( ()=> show = false, 180000)">
                        <div class="form-account-row mt-3">دریافت مجدد کد تایید (
                            <span data-countdowndeconds="180" id="countdown-verify-end">03:00</span>
                            ) دیگر
                        </div>
                    </div>

                    <div x-data="{show: false}" x-show="show" x-init="setTimeout( ()=> show = true, 180000)" style="display: none" class="mt-3">
                        <a href="" wire:click="resendSms({{ $this->user->id }})" class="link-border-verify form-account-link">ارسال مجدد کد تائید</a>
                    </div>


                </div>
                <div class="account-footer">
                    <span>کاربر جدید هستید؟</span>
                    <a href="{{ route('register') }}" class="btn-link-register">ثبت‌نام</a>
                </div>
            </div>
        </div>
    </div>

</div>
