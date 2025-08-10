<?php

namespace App\Livewire\Admin\Products\Payment;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Payment;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Payment $payment;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->payment = new Payment();
    }

    public function loadPayment()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('payments', Payment::class);
        $payment = Payment::find($id);

        if($payment->status == 'unpaid'){
            $payment->update([
                'status' => 'paid',
            ]);
        }
        elseif($payment->status == 'paid') {
            $payment->update([
                'status' => 'unpaid',
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت تسویه حساب تغییر کرد - ' . $payment->id);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function render()
    {
        $this->authorize('payments', Payment::class);
        $payments = $this->readyToload ? Payment::where('id', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.payment.index', compact('payments'));
    }
}
