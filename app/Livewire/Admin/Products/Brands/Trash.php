<?php

namespace App\Livewire\Admin\Products\Brands;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\admin\products\Brand;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Brand $brand;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->brand = new Brand;
    }

    public function loadBrand()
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
        $this->authorize('product-brands-forceDelete', Brand::class);
        $brand = Brand::withTrashed()->where('id', $this->deleteId)->first();
        $brand->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک برند برای همیشه حذف شد - ' . $brand->title);
    }

    public function restore($id)
    {
        $this->authorize('product-brands-restore', Brand::class);
        $brand = Brand::withTrashed()->find($id);
        $brand->restore();

        //! Create Log
        Log::logWritter('restore', 'یک برند بازیابی شد - ' . $brand->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('product-brands-trash', Brand::class);
        $brands = $this->readyToload ? Brand::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.products.brands.trash', compact('brands'));
    }
}
