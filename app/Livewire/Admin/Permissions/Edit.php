<?php

namespace App\Livewire\Admin\Permissions;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\Admin\permissions\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $description, $roles;
    public Permission $permission;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(Permission $permission)
    {
        $this->title        = $permission->title;
        $this->description  = $permission->description;
    }

    protected $rules = [
        'title'         =>  'required',
        'description'   =>  'required',
    ];

    public function permissionUpdate()
    {
        $this->authorize('permissions-edit', Permission::class);
        $this->validate();
        $this->permission->update($this->validate());
        $this->permission->roles()->sync($this->roles);

        //! Create Log
        Log::logWritter('update', 'سطح دسترسی ویرایش شد - ' . $this->permission->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function loadPermission()
    {
        $this->readyToload = true;
    }


    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('permissions-delete', Permission::class);
        $permission = Permission::where('id', $this->deleteId)->first();
        $permission->delete();

        //! Create Log
        Log::logWritter('delete', 'یک سطح دسترسی حذف شد - ' . $permission->title);
    }

    public function render()
    {
        $this->authorize('permissions', Permission::class);
        $permission = $this->permission;
        $permissions = $this->readyToload ? Permission::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        return view('livewire.admin.permissions.edit', compact('permission', 'permissions'));
    }
}
