<?php

namespace App\Models\admin\products;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $connection = "mysql-products";
    public $table = 'tags';

    protected $fillable = [
        'title',
        'slug',
        'isActive'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
