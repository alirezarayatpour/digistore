<?php

namespace App\Models\admin\products;

use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;
    protected $connection = "mysql-products";
    public $table = 'categories';
    protected $fillable = [
        'parent_id',
        'level',
        'title',
        'slug',
        'description',
        'image',
        'icon',
        'metaTitle',
        'metaDescription',
        'isActive'
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function getDeletedAtAttribute($deleted_at)
    {
        $deleteDate = new Verta($deleted_at);
        $deleteDate = $deleteDate->format('H:i:s - Y/m/j');
        return $deleteDate;
    }
}
