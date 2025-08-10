<?php

namespace App\Models\Home;

use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $connection = "mysql-products";
    public $table = 'orders';
    protected $fillable = [
        'user_id',
        'cart_id',
        'price',
        'status',
        'vendor_id'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function carts()
    {
        return $this->belongsTo(Cart::class, 'cart_id', 'id');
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
