<?php

namespace App\Models\Home;

use App\Models\Admin\products\Product;
use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $connection = "mysql-products";
    public $table = 'carts';
    protected $fillable = [
        'user_id',
        'price',
        'status',
        'vendor_id'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class);
    }

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function vendor()
    {
        return $this->belongsTo(User::class);
    }

    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }
}
