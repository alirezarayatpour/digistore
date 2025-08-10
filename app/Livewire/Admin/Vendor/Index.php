<?php

namespace App\Livewire\Admin\Vendor;

use App\Models\User;
use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class Index extends Component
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

    public function status($id)
    {
        $this->authorize('users-edit', User::class);
        $user = User::find($id);

        $user->update([
            'vendor_request' => 0,
            'userType'       => 'vendor'
        ]);


        //! Create Log
        Log::logWritter('update', 'وضعیت فروشندگی کاربر تغییر کرد - ' . $user->name);
        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('users-delete', User::class);
        $user = User::where('id', $this->deleteId)->first();
        $user->update([
            'vendor_request' => 0,
        ]);

        //! Create Log
        Log::logWritter('delete', 'درخواست فروشندگی کاربر حذف شد - ' . $user->name);
    }

    public function render()
    {
        $this->authorize('users', User::class);
        $users = $this->readyToload ? User::where('name', 'like', '%'.$this->search.'%')
        ->orWhere('mobile', 'like', '%'.$this->search.'%')
        ->orWhere('email', 'like', '%'.$this->search.'%')
        ->orWhere('userType', 'like', '%'.$this->search.'%')->latest()->paginate(15) : [];

        return view('livewire.admin.vendor.index', compact('users'));
    }
}
