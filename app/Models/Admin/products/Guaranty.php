<?php

namespace App\Models\Admin\products;

use App\Models\Price;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guaranty extends Model
{
    use SoftDeletes;
    protected $connection = "mysql-products";
    public $table = 'guaranties';
    protected $fillable = [
        'title',
        'slug',
        'isActive'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function prices()
    {
        return $this->belongsToMany(Price::class);
    }


    public function getDeletedAtAttribute($deleted_at)
    {
        $deleteDate = new Verta($deleted_at);
        $deleteDate = $deleteDate->format('H:i:s - Y/m/j');
        return $deleteDate;
    }
}
