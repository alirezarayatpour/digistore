<?php

namespace App\Models\Admin;

use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $connection = "mysql-settings";
    protected $fillable = ['user_id', 'ip', 'actionType', 'description'];

    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }

    public static function logWritter($actionType, $description)
    {
        if (Auth::check()) {
            $user = Auth::user()->id;
        } else {
            $user = null;
        }
        $user = $user;
        Log::create([
            'user_id'       => $user,
            'ip'            => $_SERVER['REMOTE_ADDR'],
            'actionType'    => $actionType,
            'description'   => $description
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
