<?php

namespace App\Livewire\Admin\Products\Colors;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Color;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $value, $slug, $isActive;
    public Color $color;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(Color $color)
    {
        $this->title  = $color->title;
        $this->value  = $color->value;
    }

    protected $rules = [
        'title'  =>  'required',
        'value'  =>  'required',
    ];

    public function updateColor()
    {
        $this->authorize('product-colors-edit', Color::class);
        $validate = $this->validate();

        $this->color->update($validate);

        if($this->title) {
            $this->color->update([
                'slug'     => str_replace(' ', '-', $this->title),
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'رنگ محصول ویرایش شد - ' . $this->color->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function loadColor()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('product-colors-edit', Color::class);
        $color = Color::find($id);

        if($color->isActive == 1){
            $color->update([
                'isActive' => 0,
            ]);
        }
        elseif($color->isActive == 0) {
            $color->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت رنگ محصول تغییر کرد - ' . $color->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('product-colors-delete', Color::class);
        $color = Color::where('id', $this->deleteId)->first();
        $color->delete();

        //! Create Log
        Log::logWritter('delete', 'رنگ محصول حذف شد - ' . $color->title);
    }

    public function render()
    {
        $this->authorize('product-colors-edit', Color::class);
        $colors = $this->readyToload ? Color::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $color = $this->color;
        $color->isActive == 1 ? $color->isActive = true : $color->isActive = false;

        return view('livewire.admin.products.colors.edit', compact('colors', 'color'));
    }
}
