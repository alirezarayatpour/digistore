<?php

namespace App\Models\Admin\products;

use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attribute extends Model
{
    use SoftDeletes;
    protected $connection = "mysql-products";
    public $table = 'attributes';
    protected $fillable = ['title', 'isActive', 'isFilter'];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(AttributeValue::class);
    }

    public function getDeletedAtAttribute($deleted_at)
    {
        $deleteDate = new Verta($deleted_at);
        $deleteDate = $deleteDate->format('H:i:s - Y/m/j');
        return $deleteDate;
    }
}
