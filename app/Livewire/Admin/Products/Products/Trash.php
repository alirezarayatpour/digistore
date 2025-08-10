<?php

namespace App\Livewire\Admin\Products\Products;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\admin\products\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Product $product;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->product = new Product;
    }

    public function loadProduct()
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
        $this->authorize('products-forceDelete', Product::class);
        $product = Product::withTrashed()->where('id', $this->deleteId)->first();
        $product->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک محصول برای همیشه حذف شد - ' . $product->title);
    }

    public function restore($id)
    {
        $this->authorize('products-restore', Product::class);
        $product = Product::withTrashed()->find($id);
        $product->restore();

        //! Create Log
        Log::logWritter('restore', 'یک محصول بازیابی شد - ' . $product->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('products-trash', Product::class);
        $products = $this->readyToload ? Product::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.products.products.trash', compact('products'));
    }
}
