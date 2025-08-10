<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public User $user;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->user = new User;
    }

    public function loadUser()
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
        $this->authorize('users-forceDelete', User::class);
        $user = User::withTrashed()->where('id', $this->deleteId)->first();
        $user->roles()->detach();
        $user->permissions()->detach();

        $user->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'کاربر برای همیشه حذف شد - ' . $user->name);
    }

    public function restore($id)
    {
        $this->authorize('users-restore', User::class);
        $user = User::withTrashed()->find($id);
        $user->restore();

        //! Create Log
        Log::logWritter('restore', 'کاربر بازیابی شد - ' . $user->name);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('users-trash', User::class);
        $users = $this->readyToload ? User::where('name', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(15) : [];

        return view('livewire.admin.users.trash', compact('users'));
    }
}
