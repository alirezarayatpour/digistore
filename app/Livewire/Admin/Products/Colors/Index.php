<?php

namespace App\Livewire\Admin\Products\Colors;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\products\Color;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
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

    public function mount()
    {
        $this->color = new Color();
    }

    protected $rules = [
        'title'             =>  'required',
        'value'             =>  'required',
        'slug'              =>  'nullable',
        'isActive'          =>  'nullable',
    ];

    public function colorForm()
    {
        $this->authorize('product-colors-create', Color::class);
        $this->validate();

        $color = $this->color->query()->create([
            'title'             => $this->title,
            'slug'              => str_replace(' ', '-', $this->title),
            'value'             => $this->value,
            'isActive'          => 1,
        ]);

        //! Create Log
        Log::logWritter('create', 'رنگ برای محصول ایجاد شد - ' . $color->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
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

    public function resetForm()
    {
        $this->title  = null;
        $this->value  = null;
    }

    public function render()
    {
        $this->authorize('product-colors', Color::class);
        $colors = $this->readyToload ? Color::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.colors.index', compact('colors'));
    }
}
