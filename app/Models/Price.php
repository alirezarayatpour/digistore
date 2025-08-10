<?php

namespace App\Models;

use App\Models\Admin\products\Guaranty;
use App\Models\Admin\products\Product;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $connection = "mysql-products";
    public $table = 'prices';
    protected $fillable = [
        'user_id',
        'product_id',
        'guaranty_id',
        'price',
        'number',
        'isActive'
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function products()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function guaranties()
    {
        return $this->belongsTo(Guaranty::class, 'guaranty_id', 'id');
    }

    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }
}
