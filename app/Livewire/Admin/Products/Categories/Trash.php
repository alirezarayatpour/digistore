<?php

namespace App\Livewire\Admin\Products\Categories;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use App\Models\admin\products\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Trash extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public Category $category;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->category = new Category;
    }

    public function loadCategory()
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
        $this->authorize('product-categories-forceDelete', Category::class);
        $category = Category::withTrashed()->where('id', $this->deleteId)->first();
        $category->forceDelete();

        //! Create Log
        Log::logWritter('delete', 'یک دسته برای همیشه حذف شد - ' . $category->title);
    }

    public function restore($id)
    {
        $this->authorize('product-categories-restore', Category::class);
        $category = Category::withTrashed()->find($id);
        $category->restore();

        //! Create Log
        Log::logWritter('restore', 'یک دسته بازیابی شد - ' . $category->title);
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت بازیابی شد');
    }

    public function render()
    {
        $this->authorize('product-categories-trash', Category::class);
        $categories = $this->readyToload ? Category::where('title', 'like', '%'.$this->search.'%')->onlyTrashed()->latest()->paginate(10) : [];
        return view('livewire.admin.products.categories.trash', compact('categories'));
    }
}
