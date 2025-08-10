<?php

namespace App\Livewire\Admin\Products\Attributes\Values;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\products\AttributeValue;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $value, $attribute_id, $attribute;
    public AttributeValue $attributeValue;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->attributeValue = new AttributeValue();
    }

    protected $rules = [
        'value'     =>  'required',
    ];

    public function attributeValueForm()
    {
        $this->authorize('product-attributes-create', AttributeValue::class);
        $this->validate();

        $attributeValue = $this->attributeValue->query()->create([
            'value'         =>      $this->value,
            'attribute_id'  =>      $this->attribute,
        ]);

        //! Create Log
        Log::logWritter('create', 'مقدار ویژگی برای محصول ایجاد شد - ' . $attributeValue->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function loadAttributeValue()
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
        $this->authorize('product-attributes-delete', AttributeValue::class);
        $attributeValue = AttributeValue::where('id', $this->deleteId)->first();
        $attributeValue->delete();

        //! Create Log
        Log::logWritter('delete', 'مقدار ویژگی محصول حذف شد - ' . $attributeValue->title);
    }

    public function resetForm()
    {
        $this->value    =   null;
    }

    public function render()
    {
        $this->authorize('product-attributes', AttributeValue::class);
        $attributeValues = $this->readyToload ? AttributeValue::where('value', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.attributes.values.index', compact('attributeValues'));
    }
}
