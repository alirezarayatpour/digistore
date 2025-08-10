<?php

namespace App\Livewire\Admin\Products\Galleries;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Admin\products\Image;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPagination;
    use WithFileUploads;

    public Image $image;
    public $readyToload = false;
    public $search, $picture, $product;
    protected $queryString = ['search'];
    protected $paginationTheme = 'bootstrap';
    public $deleteId;
    protected $listeners = ['deleteConfirmed' => 'delete'];

    public function mount()
    {
        $this->image = new Image();
    }

    public function galleryForm()
    {
        $this->authorize('products-create', Image::class);

        $image = $this->image->query()->create([
            'product_id'           =>  $this->product,
        ]);

        if($this->picture) {
            $picture = $this->uploadImage();
            $image->update([
                'image' => $picture,
            ]);
        }

        //! Create Log
        Log::logWritter('create', 'تصویر برای گالری محصول جدید ایجاد شد - ' . $image->products->name);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function uploadImage()
    {
        $year = now()->year;
        $month = now()->month;
        $directory = "products/galleries/$year/$month";
        $name = time() . '-' .$this->picture->getClientOriginalName();
        $this->picture->storeAs($directory, $name);
        return "$directory/$name";
    }

    public function loadImage()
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
        $this->authorize('products-delete', Image::class);
        $image = Image::where('id', $this->deleteId)->first();
        $image->delete();

        //! Create Log
        Log::logWritter('delete', 'یک تصویر از گالری محصول حذف شد - ' . $image->products->title);
    }

    public function render()
    {
        $this->authorize('products-create', Image::class);
        $images = $this->readyToload ? Image::where('product_id', 'like', '%'.$this->search.'%')->latest()->paginate(10) : [];

        return view('livewire.admin.products.galleries.index', compact('images'));
    }
}
