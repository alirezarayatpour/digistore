<?php

namespace App\Livewire\Admin\Products\Guaranties;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\admin\products\Guaranty;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Guaranty $guaranty;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->guaranty = new Guaranty;
    }

    public function loadGuaranty()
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
        $this->authorize('product-brands-forceDelete', Guaranty::class);
        $guaranty = Guaranty::withTrashed()->where('id', $this->deleteId)->first();
        $guaranty->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک گارانتی برای همیشه حذف شد - ' . $guaranty->title);
    }

    public function restore($id)
    {
        $this->authorize('product-brands-restore', Guaranty::class);
        $guaranty = Guaranty::withTrashed()->find($id);
        $guaranty->restore();

        //! Create Log
        Log::logWritter('restore', 'یک گارانتی بازیابی شد - ' . $guaranty->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('product-brands-trash', Guaranty::class);
        $guaranties = $this->readyToload ? Guaranty::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.products.guaranties.trash', compact('guaranties'));
    }
}
