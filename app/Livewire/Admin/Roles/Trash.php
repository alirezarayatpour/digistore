<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\Admin\permissions\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $description, $permissions;
    public Role $role;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->role = new Role;
    }

    public function loadRole()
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
        $this->authorize('roles-forceDelete', Role::class);
        $role = Role::withTrashed()->where('id', $this->deleteId)->first();
        $role->permissions()->detach();
        $role->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک نقش برای همیشه حذف شد - ' . $role->title);
    }

    public function restore($id)
    {
        $this->authorize('roles-restore', Role::class);
        $role = Role::withTrashed()->find($id);
        $role->restore();

        //! Create Log
        Log::logWritter('restore', 'یک نقش بازیابی شد - ' . $role->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('roles-trash', Role::class);
        $roles = $this->readyToload ? Role::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.roles.trash', compact('roles'));
    }
}
