<?php

namespace App\Livewire\Home\Users;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Home\Token;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Login extends Component
{
    public $mobile, $password;
    public User $user;

    public function mount()
    {
        $this->user = new User;
    }

    protected $rules = [
        'mobile'    =>  'required|ir_mobile',
        'password'  =>  'required'
    ];

    public function loginForm()
    {
        $this->validate();
        $user = User::where('mobile', $this->mobile)->first();

        if(isset($user) && $user->isActive == 1){
            if($user->mobile_verified_at == null) {
                $code = random_int(1000, 9999);
                if(isset($user->token->expired_at)) {
                    if($user->token->expired_at > Carbon::now()) {
                        Token::tokenCreate($user->id, $code, 'register');
                        Log::logWritter('resendSms' , 'کد تائید برای کاربر مجدد پیامک شد - ' . $user->name . 'کد تائید: ' . $code);
                        // User::sendSms($code, $user->mobile);
                    }
                } else {
                    Token::tokenCreate($user->id, $code, 'register');
                    Log::logWritter('sendSms' , 'کد تائید برای کاربر پیامک شد - ' . $user->name . 'کد تائید: ' . $code);
                    // User::sendSms($code, $user->mobile);
                }

                return to_route('mobile.verify', $user->id);
            }

            elseif(Hash::check($this->password, $user->password)) {
                Auth::loginUsingId($user->id);
                Log::logWritter('login' , 'کاربر وارد سایت شد - ' . $user->name);
                //! Role Detection
                if($user->userType == "admin") {
                    return to_route('admin.home');
                } elseif($user->userType == "user") {
                    return to_route('home');
                } elseif($user->userType == "vendor") {
                    return to_route('home');
                } else {
                    $this->dispatch('toast', 'error', 'کاربری شما در سایت تعریف نشده است!');
                }
            }
            else {
                $this->dispatch('toast', 'error', 'اطلاعات ورود نادرست است!');
            }
        } elseif($user->isActive == 0) {
            $this->dispatch('toast', 'error', 'کاربری شما غیرفعال است!');
        }
        else {
            $this->dispatch('toast', 'error', 'هنوز در سایت ثبت نام نکرده اید!');
        }
    }

    public function render()
    {
        $user = Auth::check();

        if($user){
            return to_route('admin.home');
        } else {
            return view('livewire.home.users.login')->layout('layouts.auth');
        }
    }
}
