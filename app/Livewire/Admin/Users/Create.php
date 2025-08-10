<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Create extends Component
{
    use AuthorizesRequests;

    public $name, $mobile, $email, $userType, $password, $isActive, $mobile_verified_at, $email_verified_at;
    public User $user;

    public function mount()
    {
        $this->user = new User;
    }

    protected $rules = [
        'name'                =>  'required',
        'mobile'              =>  'required',
        'email'               =>  'nullable|email',
        'userType'            =>  'required',
        'password'            =>  'required',
    ];

    public function createUser()
    {
        $this->authorize('users-create', User::class);
        $this->validate();

        $user = $this->user->query()->create([
            'name'        =>  $this->name,
            'mobile'      =>  $this->mobile,
            'email'       =>  $this->email,
            'userType'    =>  $this->userType,
            'password'    =>  Hash::make($this->password),
        ]);


        if($this->isActive) {
            $user->update([
                'isActive' => 1,
            ]);
        }

        if($this->mobile_verified_at) {
            $user->update([
                'mobile_verified_at' => now(),
            ]);
        }

        if($this->email_verified_at) {
            $user->update([
                'email_verified_at' => now(),
            ]);
        }

        $this->resetForm();

        //! Create Log
        Log::logWritter('create', 'کاربر جدید ایجاد شد - ' . $user->name);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function resetForm()
    {
        $this->name                = null;
        $this->mobile              = null;
        $this->email               = null;
        $this->userType            = null;
        $this->password            = null;
        $this->isActive            = null;
        $this->mobile_verified_at  = null;
        $this->email_verified_at   = null;
    }

    public function render()
    {
        $this->authorize('users-create', User::class);
        return view('livewire.admin.users.create');
    }
}
