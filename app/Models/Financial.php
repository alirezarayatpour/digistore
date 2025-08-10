<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    protected $connection = "mysql-products";
    public $table = 'financials';
    protected $fillable = [
        'vendor_id',
        'item_id',
        'price',
        'status',
    ];
}
