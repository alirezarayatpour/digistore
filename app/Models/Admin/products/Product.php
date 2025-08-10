<?php

namespace App\Models\Admin\products;

use App\Models\admin\products\Category;
use App\Models\Home\Item;
use App\Models\Price;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $connection = "mysql-products";
    public $table = 'products';
    protected $fillable = [
        'title',
        'slug',
        'level1_id',
        'level2_id',
        'level3_id',
        'brand_id',
        'guaranty_id',
        'description',
        'body',
        'image',
        'price',
        'discountPrice',
        'number',
        'weight',
        'viewCount',
        'digiclub',
        'orderMax',
        'orderMin',
        'special',
        'isActive'
    ];

    public function level1()
    {
        return $this->belongsTo(Category::class, 'level1_id', 'id');
    }

    public function level2()
    {
        return $this->belongsTo(Category::class, 'level2_id', 'id');
    }

    public function level3()
    {
        return $this->belongsTo(Category::class, 'level3_id', 'id');
    }

    public function brands()
    {
        return $this->belongsTo(Brand::class);
    }

    public function guaranties()
    {
        return $this->belongsTo(Guaranty::class, 'guaranty_id', 'id');
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function images()
    {
        return $this->belongsToMany(Image::class, '');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class);
    }

    public function prices()
    {
        return $this->belongsToMany(Price::class);
    }


    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }

    public function getUpdatedAtAttribute($updated_at)
    {
        $updateDate = new Verta($updated_at);
        $updateDate = $updateDate->format('H:i:s - Y/m/j');
        return $updateDate;
    }

    public function getDeletedAtAttribute($deleted_at)
    {
        $deleteDate = new Verta($deleted_at);
        $deleteDate = $deleteDate->format('H:i:s - Y/m/j');
        return $deleteDate;
    }
}
