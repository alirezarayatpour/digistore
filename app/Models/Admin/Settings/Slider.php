<?php

namespace App\Models\Admin\Settings;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $connection = "mysql-settings";
    public $table = 'sliders';

    protected $fillable = [
        'alt',
        'image',
        'link',
        'position',
    ];
}
