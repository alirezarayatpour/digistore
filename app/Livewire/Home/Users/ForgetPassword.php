<?php

namespace App\Livewire\Home\Users;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Home\Token;

class ForgetPassword extends Component
{
    public $mobile;
    public User $user;

    public function mount()
    {
        $this->user = new User;
    }

    protected $rules = [
        'mobile'    =>  'required|ir_mobile',
    ];

    public function ForgetPassForm()
    {
        $this->validate();
        $userExist = User::where('mobile', $this->mobile)->first();
        $code = random_int(1000, 9999);

        if ($userExist) {
            Token::tokenCreate($userExist->id, $code, 'register');
            Log::logWritter('resendSms' , 'کد تائید برای کاربر مجدد پیامک شد - ' . $userExist->name . 'کد تائید: ' . $code);
            // User::sendSms($code, $userExist->mobile);
            return to_route('forget-verify-password', $userExist->id);

        } else {
            $this->dispatch('toast', 'error', 'کاربری با این موبایل ثبت نام نکرده است!');
        }
    }

    public function render()
    {
        return view('livewire.home.users.forget-password')->layout('layouts.auth');
    }
}
