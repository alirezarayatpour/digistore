<?php

namespace App\Livewire\Admin\Permissions;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\Admin\permissions\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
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

    public function mount()
    {
        $this->permission = new Permission;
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
        $this->authorize('permissions-forceDelete', Permission::class);
        $permission = Permission::withTrashed()->where('id', $this->deleteId)->first();
        $permission->roles()->detach();
        $permission->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک سطح دسترسی برای همیشه حذف شد - ' . $permission->title);
    }

    public function restore($id)
    {
        $this->authorize('permissions-restore', Permission::class);
        $permission = Permission::withTrashed()->find($id);
        $permission->restore();

        //! Create Log
        Log::logWritter('restore', 'یک نقش بازیابی شد - ' . $permission->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('permissions', Permission::class);
        $permissions = $this->readyToload ? Permission::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.permissions.trash', compact('permissions'));
    }
}
