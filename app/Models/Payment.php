<?php

namespace App\Models;

use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $connection = "mysql-products";
    public $table = 'payments';
    protected $fillable = [
        'vendor_id',
        'price',
        'status',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'vendor_id', 'id');
    }

    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }
}
