<?php

namespace App\Livewire\Admin\Products\Guaranties;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\products\Guaranty;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $slug, $isActive;
    public Guaranty $guaranty;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->guaranty = new Guaranty();
    }

    protected $rules = [
        'title'             =>  'required',
        'slug'              =>  'nullable',
        'isActive'          =>  'nullable',
    ];

    public function guarantyForm()
    {
        $this->authorize('product-guaranties-create', Guaranty::class);
        $this->validate();

        $guaranty = $this->guaranty->query()->create([
            'title'             => $this->title,
            'slug'              => str_replace(' ', '-', $this->title),
            'isActive'          => 1,
        ]);

        //! Create Log
        Log::logWritter('create', 'گارانتی برای محصول ایجاد شد - ' . $guaranty->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function loadGuaranty()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('product-guaranties-edit', Guaranty::class);
        $guaranty = Guaranty::find($id);

        if($guaranty->isActive == 1){
            $guaranty->update([
                'isActive' => 0,
            ]);
        }
        elseif($guaranty->isActive == 0) {
            $guaranty->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت گارانتی محصول تغییر کرد - ' . $guaranty->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('product-guaranties-delete', Guaranty::class);
        $guaranty = Guaranty::where('id', $this->deleteId)->first();
        $guaranty->delete();

        //! Create Log
        Log::logWritter('delete', 'گارانتی محصول حذف شد - ' . $guaranty->title);
    }

    public function resetForm()
    {
        $this->title      = null;
    }

    public function render()
    {
        $this->authorize('product-guaranties', Guaranty::class);
        $guaranties = $this->readyToload ? Guaranty::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.guaranties.index', compact('guaranties'));
    }
}
