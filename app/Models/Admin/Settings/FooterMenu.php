<?php

namespace App\Models\Admin\Settings;

use Illuminate\Database\Eloquent\Model;

class FooterMenu extends Model
{
    protected $connection = "mysql-settings";
    protected $table = 'footer-menus';
    protected $fillable = ['title', 'url', 'type', 'isActive'];
}
