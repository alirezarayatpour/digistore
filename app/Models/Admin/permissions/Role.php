<?php

namespace App\Models\Admin\permissions;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\permissions\Permission;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;

    protected $connection = "mysql";
    protected $fillable = ['title', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}
