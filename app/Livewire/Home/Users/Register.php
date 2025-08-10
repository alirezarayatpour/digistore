<?php

namespace App\Livewire\Home\Users;

use App\Models\Admin\Log;
use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Home\Token;
use Illuminate\Support\Facades\Hash;

class Register extends Component
{
    public $name, $mobile, $password, $password_confirmation;
    public User $user;

    public function mount()
    {
        $this->user = new User;
    }

    protected $rules = [
        'name'      =>  'required|min:5',
        'mobile'    =>  'required|ir_mobile',
        'password'  =>  'required|min:8|confirmed'
    ];

    public function registerForm()
    {
        $this->validate();
        $userExist = User::where('mobile', $this->mobile)->first();
        $code = random_int(1000,9999);

        if ($userExist && $userExist->mobile_verified_at == null)
        {
            Token::tokenCreate($userExist->id, $code, 'register');
            // User::sendSms($code, $userExist->mobile);
            return to_route('mobile.verify', $userExist->id);

        }
        elseif ($userExist && $userExist->mobile_verified_at != null)
        {
            $this->dispatch('toast', 'error', 'این کاربر از قبل ثبت نام کرده است!');
        }
        else
        {
            $user = User::create([
                'name'      => $this->name,
                'mobile'    => $this->mobile,
                'password'  => Hash::make($this->password)
            ]);

            Token::tokenCreate($user->id, $code, 'register');
            Log::logWritter('create', 'کاربر جدید در سایت ثبت نام کرد - ' . $user->name);
            // User::sendSms($code, $user->mobile);
            return to_route('mobile.verify', $user->id);
        }
    }

    public function render()
    {
        return view('livewire.home.users.register')->layout('layouts.auth');
    }
}
