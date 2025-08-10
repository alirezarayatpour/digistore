<?php

namespace App\Models\Admin\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FooterLogo extends Model
{
    use SoftDeletes;

    protected $connection = "mysql-settings";
    protected $table = 'footer-logos';
    protected $fillable = ['title', 'image', 'type', 'isActive'];
}
