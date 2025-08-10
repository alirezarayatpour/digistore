<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\Admin\permissions\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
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

    protected $rules = [
        'title'         =>  'required',
        'description'   =>  'required',
    ];

    public function roleForm()
    {
        $this->authorize('roles-create', Role::class);
        $this->validate();

        $role = $this->role->query()->create([
            'title'        =>  $this->title,
            'description'  =>  $this->description,
        ]);
        $role->permissions()->sync($this->permissions);
        $this->resetForm();

        //! Create Log
        Log::logWritter('create', 'نقش جدید ایجاد شد - ' . $role->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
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

    public function resetForm()
    {
        $this->title        = null;
        $this->description  = null;
        $this->permissions  = null;
    }

    public function render()
    {
        $this->authorize('roles', Role::class);
        $roles = $this->readyToload ? Role::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        return view('livewire.admin.roles.index', compact('roles'));
    }
}
