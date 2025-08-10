<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\permissions\Role as Roles;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Admin\permissions\Permission as Permissions;

class Permission extends Component
{
    use AuthorizesRequests;

    public $user, $roles, $permissions;

    protected $rules = [
        'roles'         =>  'nullable',
        'permissions'   =>  'nullable',
    ];

    public function userPermissionForm()
    {
        $this->authorize('users-permission', User::class);

        $this->validate();
        $user = User::findOrFail($this->user);

        $user->roles()->sync($this->roles);
        $user->permissions()->sync($this->permissions);

        //! Create Log
        Log::logWritter('update', 'سطح دسترسی کاربر ویرایش شد - ' . $user->name);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function render()
    {
        $this->authorize('users-permission', User::class);

        $user = $this->user;
        $user = User::findOrFail($user);

        $userRole = $user->roles()->pluck('id')->toArray();
        $userPermission = $user->permissions()->pluck('id')->toArray();
        $roles = Roles::all();
        $permissions = Permissions::all();

        return view('livewire.admin.users.permission', compact('userRole', 'roles', 'userPermission', 'permissions', 'user'));
    }
}
