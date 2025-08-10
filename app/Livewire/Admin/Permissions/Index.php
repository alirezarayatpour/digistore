<?php

namespace App\Livewire\Admin\Permissions;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\Admin\permissions\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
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

    protected $rules = [
        'title'         =>  'required',
        'description'   =>  'required',
    ];

    public function PermissionForm()
    {
        $this->authorize('permissions-create', Permission::class);
        $this->validate();

        $permission = $this->permission->query()->create([
            'title'        =>  $this->title,
            'description'  =>  $this->description,
        ]);
        $permission->roles()->sync($this->roles);
        $this->resetForm();

        //! Create Log
        Log::logWritter('create', 'سطح دسترسی جدید ایجاد شد - ' . $permission->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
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

    public function resetForm()
    {
        $this->title        = null;
        $this->description  = null;
        $this->roles  = null;
    }

    public function render()
    {
        $this->authorize('permissions', Permission::class);
        $permissions = $this->readyToload ? Permission::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        return view('livewire.admin.permissions.index', compact('permissions'));
    }
}
