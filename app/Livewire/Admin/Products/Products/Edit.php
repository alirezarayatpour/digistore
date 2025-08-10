<?php

namespace App\Livewire\Admin\Products\Products;

use Livewire\Component;
use App\Models\Admin\Log;
use Livewire\WithFileUploads;
use App\Models\Admin\products\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Edit extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;

    public  $title, $slug, $level1_id, $level2_id, $level3_id, $brand_id, $guaranty_id, $description,
            $body, $image, $price, $discountPrice, $number, $weight, $orderMax, $orderMin, $tags, $colors,
            $isActive, $special;

    public Product $product;

    public function mount(Product $product)
    {
        $this->title            = $product->title;
        $this->level1_id        = $product->level1_id;
        $this->level2_id        = $product->level2_id;
        $this->level3_id        = $product->level3_id;
        $this->brand_id         = $product->brand_id;
        $this->guaranty_id      = $product->guaranty_id;
        $this->description      = $product->description;
        $this->body             = $product->body;
        $this->price            = $product->price;
        $this->discountPrice    = $product->discountPrice;
        $this->number           = $product->number;
        $this->weight           = $product->weight;
        $this->orderMax         = $product->orderMax;
        $this->orderMin         = $product->orderMin;
        $this->isActive         = $product->isActive;
        $this->special          = $product->special;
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
        'isActive'        =>  'required',
        'special'         =>  'required',
    ];

    public function editProduct()
    {
        $this->authorize('products-edit', Product::class);

        $this->validate();

        $this->product->query()->update([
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
            'isActive'        =>  $this->isActive,
            'special'         =>  $this->special,
        ]);

        if($this->tags) {
            $this->product->tags()->sync($this->tags);
        }

        if($this->colors) {
            $this->product->colors()->sync($this->colors);
        }

        if($this->image) {
            $this->product->update([
                'image' => $this->uploadImage(),
            ]);
        }

        //! Create Log
        Log::logWritter('update', 'محصول ویرایش شد - ' . $this->product->title);

        $this->dispatch('toast', 'success', 'اطلاعات با موفقیت ویرایش شد');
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

    public function render()
    {
        $this->authorize('products-edit', Product::class);
        $product = $this->product;

        return view('livewire.admin.products.products.edit', compact('product'));
    }
}
