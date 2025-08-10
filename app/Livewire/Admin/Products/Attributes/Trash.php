<?php

namespace App\Livewire\Admin\Products\Attributes;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\admin\products\Attribute;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Attribute $attribute;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->attribute = new Attribute;
    }

    public function loadAttribute()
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
        $this->authorize('product-attributes-forceDelete', Attribute::class);
        $attribute = Attribute::withTrashed()->where('id', $this->deleteId)->first();
        $attribute->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک ویژگی برای همیشه حذف شد - ' . $attribute->title);
    }

    public function restore($id)
    {
        $this->authorize('product-attributes-restore', Attribute::class);
        $attribute = Attribute::withTrashed()->find($id);
        $attribute->restore();

        //! Create Log
        Log::logWritter('restore', 'یک ویژگی بازیابی شد - ' . $attribute->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('product-attributes-trash', Attribute::class);
        $attributes = $this->readyToload ? Attribute::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.products.attributes.trash', compact('attributes'));
    }
}
