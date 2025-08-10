<?php

namespace App\Livewire\Admin\Products\Brands;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\admin\products\Brand;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;
    use WithPagination;

    public $title, $slug, $image, $isActive;
    public Brand $brand;
    public $readyToload = false;
    public $search;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount(Brand $brand)
    {
        $this->title           = $brand->title;
    }

    protected $rules = [
        'title'             =>  'required',
        'image'             =>  'nullable',
    ];

    public function updateBrand()
    {
        $this->authorize('product-brands-edit', Brand::class);
        $validate = $this->validate();

        $this->brand->update($validate);

        if($this->title) {
            $this->brand->update([
                'slug'     => str_replace(' ', '-', $this->title),
            ]);
        }

        if($this->image) {
            $uploadImage = $this->uploadImage();
            $this->brand->update([
                'image' => $uploadImage,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'برند محصول ویرایش شد - ' . $this->brand->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
    }

    public function uploadImage()
    {
        $year = now()->year;
        $month = now()->month;
        $directory = "products/brands/$year/$month";
        $name = time() . '-' .$this->image->getClientOriginalName();
        $this->image->storeAs($directory, $name);
        return "$directory/$name";
    }

    public function loadBrand()
    {
        $this->readyToload = true;
    }

    public function status($id)
    {
        $this->authorize('product-brands-edit', Brand::class);
        $brand = Brand::find($id);

        if($brand->isActive == 1){
            $brand->update([
                'isActive' => 0,
            ]);
        }
        elseif($brand->isActive == 0) {
            $brand->update([
                'isActive' => 1,
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'وضعیت برند محصول تغییر کرد - ' . $brand->title);

        $this->dispatch('toast', 'success', 'وضعیت با موفقیت تغییر یافت');
    }

    public function deleteConfirmation($id)
    {
        $this->deleteId = $id;
        $this->dispatch('show-delete-confirmation');
    }

    public function delete()
    {
        $this->authorize('product-brands-delete', Brand::class);
        $brand = Brand::where('id', $this->deleteId)->first();
        $brand->delete();

        //! Create Log
        Log::logWritter('delete', 'برند محصول حذف شد - ' . $brand->title);
    }

    public function render()
    {
        $this->authorize('product-brands-edit', Brand::class);
        $brands = $this->readyToload ? Brand::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];
        $brand = $this->brand;
        $brand->isActive == 1 ? $brand->isActive = true : $brand->isActive = false;

        return view('livewire.admin.products.brands.edit', compact('brands', 'brand'));
    }
}
