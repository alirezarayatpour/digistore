<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\Admin\permissions\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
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

    public function mount(Role $role)
    {
        $this->title        = $role->title;
        $this->description  = $role->description;
    }

    protected $rules = [
        'title'         =>  'required',
        'description'   =>  'required',
    ];

    public function roleUpdate()
    {
        $this->authorize('roles-edit', Role::class);
        $this->validate();
        $this->role->update($this->validate());
        $this->role->permissions()->sync($this->permissions);

        //! Create Log
        Log::logWritter('update', 'نقش ویرایش شد - ' . $this->role->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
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
        $this->authorize('roles-delete', Role::class);
        $role = Role::where('id', $this->deleteId)->first();
        $role->delete();

        //! Create Log
        Log::logWritter('delete', 'یک نقش حذف شد - ' . $role->title);
    }

    public function render()
    {
        $this->authorize('roles', Role::class);
        $role = $this->role;
        $roles = $this->readyToload ? Role::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        return view('livewire.admin.roles.edit', compact('role', 'roles'));
    }
}
