<?php

namespace App\Models\Admin\products;

use Hekmatinasser\Verta\Verta;
use App\Models\Admin\products\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Color extends Model
{
    use SoftDeletes;
    protected $connection = "mysql-products";
    public $table = 'colors';
    protected $fillable = [
        'title',
        'slug',
        'value',
        'isActive'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function getDeletedAtAttribute($deleted_at)
    {
        $deleteDate = new Verta($deleted_at);
        $deleteDate = $deleteDate->format('H:i:s - Y/m/j');
        return $deleteDate;
    }
}
