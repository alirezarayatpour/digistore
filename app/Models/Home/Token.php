<?php

namespace App\Models\Home;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    protected $connection = "mysql";

    protected $fillable = ['user_id', 'code', 'type', 'expired_at'];

    public static function tokenCreate($user_id, $code, $type)
    {
        Token::create([
            'user_id'    => $user_id,
            'code'       => $code,
            'type'       => $type,
            'expired_at' => Carbon::now()->addMinutes(3)
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
