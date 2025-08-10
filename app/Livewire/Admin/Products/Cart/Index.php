<?php

namespace App\Livewire\Admin\Products\Cart;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Home\Cart;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Cart $cart;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->cart = new Cart();
    }

    public function loadCart()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('orders', Cart::class);
        $cart = Cart::find($id);

        if($cart->isActive == 1){
            $cart->update([
                'isActive' => 0,
            ]);
        }
        elseif($cart->isActive == 0) {
            $cart->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت سبد خرید تغییر کرد - ' . $cart->id);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('orders', Cart::class);
        $cart = Cart::where('id', $this->deleteId)->first();
        $cart->delete();

        //! Create Log
        Log::logWritter('delete', 'سبد خرید حذف شد - ' . $cart->id);
    }

    public function render()
    {
        $this->authorize('orders', Cart::class);
        $carts = $this->readyToload ? Cart::where('id', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.cart.index', compact('carts'));
    }
}
