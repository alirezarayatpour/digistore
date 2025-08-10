<?php

namespace App\Livewire\Admin\Products\Categories\Create;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Category;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Level2 extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public $title, $slug, $description, $metaTitle, $metaDescription, $isActive, $parent_id;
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

    protected $rules = [
        'title'             =>  'required',
        'slug'              =>  'nullable',
        'description'       =>  'nullable',
        'metaTitle'         =>  'required',
        'metaDescription'   =>  'required',
        'isActive'          =>  'nullable',
        'parent_id'         =>  'required',
    ];

    public function categoryForm()
    {
        $this->authorize('product-categories-create', Category::class);
        $this->validate();

        $category = $this->category->query()->create([
            'title'             => $this->title,
            'slug'              => str_replace(' ', '-', $this->title),
            'description'       => $this->description,
            'metaTitle'         => $this->metaTitle,
            'metaDescription'   => $this->metaDescription,
            'parent_id'         => $this->parent_id,
            'level'             => 2,
        ]);

        //! Create Log
        Log::logWritter('create', 'دسته بندی برای محصول ایجاد شد - ' . $category->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function loadCategory()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('product-categories-edit', Category::class);
        $category = Category::find($id);

        if($category->isActive == 1){
            $category->update([
                'isActive' => 0,
            ]);
        }
        elseif($category->isActive == 0) {
            $category->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت دسته محصول تغییر کرد - ' . $category->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('product-categories-delete', Category::class);
        $category = Category::where('id', $this->deleteId)->first();
        $category->delete();

        //! Create Log
        Log::logWritter('delete', 'دسته محصول حذف شد - ' . $category->title);
    }

    public function resetForm()
    {
        $this->title  = null;
        $this->description   = null;
        $this->metaTitle   = null;
        $this->metaDescription   = null;
        $this->parent_id   = null;
    }

    public function render()
    {
        $this->authorize('product-categories', Category::class);
        $categories = $this->readyToload ? Category::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $parents = Category::where('level', 1)->where('isActive', 1)->get();

        return view('livewire.admin.products.categories.create.level2', compact('categories', 'parents'));
    }
}
