<?php

namespace App\Livewire\Admin\Products\Colors;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\admin\products\Color;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Color $color;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->color = new Color;
    }

    public function loadColor()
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
        $this->authorize('product-colors-forceDelete', Color::class);
        $color = Color::withTrashed()->where('id', $this->deleteId)->first();
        $color->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک رنگ برای همیشه حذف شد - ' . $color->title);
    }

    public function restore($id)
    {
        $this->authorize('product-colors-restore', Color::class);
        $color = Color::withTrashed()->find($id);
        $color->restore();

        //! Create Log
        Log::logWritter('restore', 'یک رنگ بازیابی شد - ' . $color->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('product-colors-trash', Color::class);
        $colors = $this->readyToload ? Color::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.products.colors.trash', compact('colors'));
    }
}
