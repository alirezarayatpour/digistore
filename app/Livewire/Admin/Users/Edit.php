<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;

class Edit extends Component
{
    use AuthorizesRequests;

    public $name, $mobile, $email, $userType, $password;
    public User $user;

    public function mount(User $user)
    {
        $this->name     = $user->name;
        $this->mobile   = $user->mobile;
        $this->email    = $user->email;
        $this->userType = $user->userType;
        $this->password = $user->password;
    }

    protected $rules = [
        'name'      =>  'required',
        'mobile'    =>  'required',
        'email'     =>  'nullable',
        'userType'  =>  'nullable',
        'password'  =>  'nullable',
    ];

    public function updateUser()
    {
        $this->authorize('users-edit', User::class);

        $validate = $this->validate();
        $this->user->update($validate);

        if($this->password != NULL) {
            $this->user->update([
                'password' => Hash::make($this->password),
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'کاربر ویرایش شد - ' . $this->user->name);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function render()
    {
        $this->authorize('users-edit', User::class);
        $user = $this->user;

        return view('livewire.admin.users.edit', compact('user'));
    }
}
