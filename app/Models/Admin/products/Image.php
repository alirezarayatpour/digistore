<?php

namespace App\Models\Admin\products;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $connection = "mysql-products";
    public $table = 'images';
    protected $fillable = [
        'product_id',
        'image',
    ];

    public function products()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
