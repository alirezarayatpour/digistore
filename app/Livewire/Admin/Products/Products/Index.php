<?php

namespace App\Livewire\Admin\Products\Products;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\products\Product;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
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
        $this->product = new Product();
    }

    public function loadProduct()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('products-edit', Product::class);
        $product = Product::find($id);

        if($product->isActive == 1){
            $product->update([
                'isActive' => 0,
            ]);
        }
        elseif($product->isActive == 0) {
            $product->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت محصول تغییر کرد - ' . $product->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function statusSpecial($id)
    {
        $this->authorize('products-edit', Product::class);
        $product = Product::find($id);

        if($product->special == 1){
            $product->update([
                'special' => 0,
            ]);
        }
        elseif($product->special == 0) {
            $product->update([
                'special' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت محصول ویژه تغییر کرد - ' . $product->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('products-delete', Product::class);
        $product = Product::where('id', $this->deleteId)->first();
        $product->delete();

        //! Create Log
        Log::logWritter('delete', 'محصول حذف شد - ' . $product->title);
    }

    public function render()
    {
        $this->authorize('products', Product::class);
        $products = $this->readyToload ? Product::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.products.index', compact('products'));
    }
}
