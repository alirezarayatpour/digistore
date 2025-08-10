<?php

namespace App\Livewire\Admin\Products\Attributes;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Attribute;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $isFilter, $isActive;
    public Attribute $attribute;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(Attribute $attribute)
    {
        $this->title        = $attribute->title;
        $this->isActive     = $attribute->isActive;
        $this->isFilter     = $attribute->isFilter;
    }

    protected $rules = [
        'title'             =>  'required',
        'isActive'          =>  'nullable',
        'isFilter'          =>  'nullable',
    ];

    public function updateAttribute()
    {
        $this->authorize('product-attributes-edit', Attribute::class);
        $validate = $this->validate();

        $this->attribute->update($validate);

        //! Create Log
        Log::logWritter('update', 'ویژگی محصول ویرایش شد - ' . $this->attribute->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function loadAttribute()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('product-attributes-edit', Attribute::class);
        $attribute = Attribute::find($id);

        if($attribute->isActive == 1){
            $attribute->update([
                'isActive' => 0,
            ]);
        }
        elseif($attribute->isActive == 0) {
            $attribute->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت ویژگی محصول تغییر کرد - ' . $attribute->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function statusFilter($id)
    {
        $this->authorize('product-attributes-edit', Attribute::class);
        $attribute = Attribute::find($id);

        if($attribute->isFilter == 1){
            $attribute->update([
                'isFilter' => 0,
            ]);
        }
        elseif($attribute->isFilter == 0) {
            $attribute->update([
                'isFilter' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت فیلتر محصول تغییر کرد - ' . $attribute->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('product-attributes-delete', Attribute::class);
        $attribute = Attribute::where('id', $this->deleteId)->first();
        $attribute->delete();

        //! Create Log
        Log::logWritter('delete', 'ویژگی محصول حذف شد - ' . $attribute->title);
    }

    public function render()
    {
        $this->authorize('product-attributes-edit', Attribute::class);
        $attributes = $this->readyToload ? Attribute::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $attribute = $this->attribute;
        $attribute->isActive == 1 ? $attribute->isActive = true : $attribute->isActive = false;

        return view('livewire.admin.products.attributes.edit', compact('attributes', 'attribute'));
    }
}
