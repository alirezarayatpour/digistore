<?php

namespace App\Livewire\Admin\Products\Transaction;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Home\Transaction;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Transaction $transaction;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->transaction = new Transaction();
    }

    public function loadTransaction()
    {
        $this->readyToload = true;
    }


    public function render()
    {
        $this->authorize('transactions', Transaction::class);
        $transactions = $this->readyToload ? Transaction::where('id', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.transaction.index', compact('transactions'));
    }
}
