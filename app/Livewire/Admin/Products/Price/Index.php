<?php

namespace App\Livewire\Admin\Products\Price;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Price;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Price $price;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->price = new Price();
    }

    public function loadPrice()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('products', Price::class);
        $price = Price::find($id);

        if($price->isActive == 1){
            $price->update([
                'isActive' => 0,
            ]);
        }
        elseif($price->isActive == 0) {
            $price->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت محصول تغییر کرد - ' . $price->id);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function render()
    {
        $this->authorize('products', Price::class);
        $prices = $this->readyToload ? Price::where('id', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.price.index', compact('prices'));
    }
}
