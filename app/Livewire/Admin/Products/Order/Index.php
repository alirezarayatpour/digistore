<?php

namespace App\Livewire\Admin\Products\Order;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Home\Order;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Order $order;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->order = new Order();
    }

    public function loadOrder()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('orders', Order::class);
        $order = Order::find($id);

        if($order->isActive == 1){
            $order->update([
                'isActive' => 0,
            ]);
        }
        elseif($order->isActive == 0) {
            $order->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت سفارش تغییر کرد - ' . $order->id);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('orders', Order::class);
        $order = Order::where('id', $this->deleteId)->first();
        $order->delete();

        //! Create Log
        Log::logWritter('delete', 'سفارش حذف شد - ' . $order->id);
    }

    public function render()
    {
        $this->authorize('orders', Order::class);
        $orders = $this->readyToload ? Order::where('id', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.order.index', compact('orders'));
    }
}
