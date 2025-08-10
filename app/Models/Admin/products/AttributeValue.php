<?php

namespace App\Models\Admin\products;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttributeValue extends Model
{
    use SoftDeletes;
    protected $connection = "mysql-products";
    public $table = 'attribute_values';
    protected $fillable = ['attribute_id' , 'value'];

    public function attributes()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id', 'id');
    }
}
