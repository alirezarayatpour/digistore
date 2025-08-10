<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $connection = "mysql";
    protected $table = 'addresses';

    protected $fillable = [
        'title',
        'deliverName',
        'phone',
        'postCode',
        'province_id',
        'city_id',
        'user_id',
        'address',
    ];

    public function provinces()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function cities()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }
}
