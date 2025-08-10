<?php

namespace App\Models\Home;

use App\Models\Admin\products\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $connection = "mysql-products";
    public $table = 'items';
    protected $fillable = [
        'user_id',
        'cart_id',
        'order_id',
        'product_id',
        'price',
        'number',
        'vendor_id'
    ];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function carts()
    {
        return $this->belongsTo(Cart::class);
    }

    public function products()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function orders()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class);
    }
}
