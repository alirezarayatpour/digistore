<?php

namespace App\Livewire\Admin\Products\Brands;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\products\Brand;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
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

    public function mount()
    {
        $this->brand = new Brand();
    }

    protected $rules = [
        'title'             =>  'required',
        'slug'              =>  'nullable',
        'image'             =>  'nullable',
        'isActive'          =>  'nullable',
    ];

    public function brandForm()
    {
        $this->authorize('product-brands-create', Brand::class);
        $this->validate();

        $brand = $this->brand->query()->create([
            'title'             => $this->title,
            'slug'              => str_replace(' ', '-', $this->title),
            'isActive'          => 1,
        ]);

        if($this->image) {
            $brand->update([
                'image' => $this->uploadImage(),
            ]);
        }

        //! Create Log
        Log::logWritter('create', 'برند برای محصول ایجاد شد - ' . $brand->title);

        $this->resetForm();
        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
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

    public function resetForm()
    {
        $this->title      = null;
        $this->image      = null;
    }

    public function render()
    {
        $this->authorize('product-brands', Brand::class);
        $brands = $this->readyToload ? Brand::where('title', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.brands.index', compact('brands'));
    }
}
