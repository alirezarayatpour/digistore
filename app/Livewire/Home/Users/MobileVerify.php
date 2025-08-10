<?php

namespace App\Livewire\Home\Users;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Home\Token;
use Illuminate\Support\Facades\Auth;

class MobileVerify extends Component
{
    public $user;
    public $token;
    public $code;

    protected $rules = [
        'code' => 'required',
    ];

    public function mount($id)
    {
        $this->user = User::findOrFail($id);
        $this->token = Token::where('user_id', $id)->latest()->first();
    }

    public function verifyCode()
    {
        $this->validate();
        if($this->token->code == $this->code)
        {
            if($this->token->expired_at > Carbon::now()) {
                $this->user->update([
                    'mobile_verified_at' => now(),
                ]);
                Auth::loginUsingId($this->user->id);
                //TODO

                //!Role Detect
                return to_route('admin.home');
            }

            else {
                //TODO

                //!Show Button Repeat Send Sms
                $this->dispatch('toast', 'error', 'کد تائید منقضی شده است!'.'<br/>'.'بر روی دکمه ارسال مجدد کلیک کنید.');
            }
        }

        else {
            $this->dispatch('toast', 'error', 'کد تائیدیه اشتباه است!');
        }
    }

    public function resendSms($id)
    {
        $user = User::find($id);
        $code = random_int(1000, 9999);
        Token::tokenCreate($user->id, $code, 'register');
        Log::logWritter('resendSms' , 'کد تائید برای کاربر مجدد پیامک شد - ' . $user->name . 'کد تائید: ' . $code);
        // User::sendSms($code, $user->mobile);
        return $this->redirect(request()->header('Referer'));
    }

    public function render()
    {
        $user = $this->user;
        return view('livewire.home.users.mobile-verify', compact('user'))->layout('layouts.auth');
    }
}
