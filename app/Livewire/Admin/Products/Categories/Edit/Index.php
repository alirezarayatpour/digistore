<?php

namespace App\Livewire\Admin\Products\Categories\Edit;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Category;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;
    use WithPagination;

    public $title, $slug, $description, $metaTitle, $metaDescription, $icon, $image;
    public Category $category;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(Category $category)
    {
        $this->title           = $category->title;
        $this->description     = $category->description;
        $this->metaTitle       = $category->metaTitle;
        $this->metaDescription = $category->metaDescription;
        $this->icon            = $category->icon;
    }

    protected $rules = [
        'title'             =>  'required',
        'description'       =>  'nullable',
        'metaTitle'         =>  'required',
        'metaDescription'   =>  'required',
        'icon'              =>  'nullable',
    ];

    public function updateCategory()
    {
        $this->authorize('product-categories-edit', Category::class);
        $validate = $this->validate();

        $this->category->update($validate);

        if($this->title) {
            $this->category->update([
                'slug'              => str_replace(' ', '-', $this->title),
            ]);
        }

        if($this->image) {
            $uploadImage = $this->uploadImage();
            $this->category->update([
                'image' => $uploadImage,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'دسته محصول ویرایش شد - ' . $this->category->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function uploadImage()
    {
        $year = now()->year;
        $month = now()->month;
        $directory = "products/categories/$year/$month";
        $name = time() . '-' .$this->image->getClientOriginalName();
        $this->image->storeAs($directory, $name);
        return "$directory/$name";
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

    public function render()
    {
        $this->authorize('product-categories-edit', Category::class);
        $categories = $this->readyToload ? Category::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $category = $this->category;
        $category->isActive == 1 ? $category->isActive = true : $category->isActive = false;

        return view('livewire.admin.products.categories.edit.index', compact('categories', 'category'));
    }
}
