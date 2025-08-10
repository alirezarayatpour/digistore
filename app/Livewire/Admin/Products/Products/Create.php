<?php

namespace App\Livewire\Admin\Products\Products;

use Livewire\Component;
use App\Models\Admin\Log;
use App\Models\Admin\products\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\WithFileUploads;

class Create extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;

    public  $title, $slug, $level1_id, $level2_id, $level3_id, $brand_id, $guaranty_id, $description,
            $body, $image, $price, $discountPrice, $number, $weight, $orderMax, $orderMin, $tags, $colors,
            $isActive, $special;

    public Product $product;

    public function mount()
    {
        $this->product = new Product;
    }

    protected $rules = [
        'title'           =>  'required',
        'slug'            =>  'nullable',
        'level1_id'       =>  'required',
        'level2_id'       =>  'required',
        'level3_id'       =>  'required',
        'brand_id'        =>  'required',
        'guaranty_id'     =>  'required',
        'description'     =>  'required',
        'body'            =>  'required',
        'image'           =>  'nullable',
        'price'           =>  'required',
        'discountPrice'   =>  'nullable',
        'number'          =>  'required',
        'weight'          =>  'nullable',
        'orderMax'        =>  'required',
        'orderMin'        =>  'required',
    ];

    public function createProduct()
    {
        $this->authorize('products-create', Product::class);
        $this->validate();

        $product = $this->product->query()->create([
            'title'           =>  $this->title,
            'slug'            =>  str_replace(' ', '-', $this->title),
            'level1_id'       =>  $this->level1_id,
            'level2_id'       =>  $this->level2_id,
            'level3_id'       =>  $this->level3_id,
            'brand_id'        =>  $this->brand_id,
            'guaranty_id'     =>  $this->guaranty_id,
            'description'     =>  $this->description,
            'body'            =>  $this->body,
            'price'           =>  $this->price,
            'discountPrice'   =>  $this->discountPrice,
            'number'          =>  $this->number,
            'weight'          =>  $this->weight,
            'orderMax'        =>  $this->orderMax,
            'orderMin'        =>  $this->orderMin,
        ]);

        $product->tags()->sync($this->tags);
        $product->colors()->sync($this->colors);

        if($this->image) {
            $product->update([
                'image' => $this->uploadImage(),
            ]);
        }

        if($this->isActive) {
            $product->update([
                'isActive' => 1,
            ]);
        }

        if($this->special) {
            $product->update([
                'special' => 1,
            ]);
        }

        $this->resetForm();

        //! Create Log
        Log::logWritter('create', 'محصول جدید ایجاد شد - ' . $product->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ثبت شد');
    }

    public function uploadImage()
    {
        $year = now()->year;
        $month = now()->month;
        $directory = "products/products/$year/$month";
        $name = time() . '-' .$this->image->getClientOriginalName();
        $this->image->storeAs($directory, $name);
        return "$directory/$name";
    }

    public function resetForm()
    {
        $this->title            = null;
        $this->slug             = null;
        $this->level1_id        = null;
        $this->level2_id        = null;
        $this->level3_id        = null;
        $this->brand_id         = null;
        $this->guaranty_id      = null;
        $this->description      = null;
        $this->body             = null;
        $this->price            = null;
        $this->discountPrice    = null;
        $this->number           = null;
        $this->weight           = null;
        $this->orderMax         = null;
        $this->orderMin         = null;
        $this->special          = null;
        $this->isActive         = null;
        $this->image            = null;
        $this->tags             = null;
        $this->colors           = null;
    }

    public function render()
    {
        $this->authorize('products-create', Product::class);

        return view('livewire.admin.products.products.create');
    }
}
