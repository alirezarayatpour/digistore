<?php

namespace App\Livewire\Home\Users;

use App\Models\User;
use Livewire\Component;
use App\Models\Home\Token;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePassword extends Component
{
    public $user, $token, $code, $password, $password_confirmation;

    public function mount($id)
    {
        $this->user = User::findOrFail($id);
    }

    protected $rules = [
        'password'  =>  'required|min:8|confirmed'
    ];

    public function changePassword()
    {
        $this->validate();
        $this->user->update([
            'password' => Hash::make($this->password)
        ]);
        Auth::loginUsingId($this->user->id);
        return to_route('admin.home');
    }

    public function render()
    {
        return view('livewire.home.users.change-password')->layout('layouts.auth');
    }
}
