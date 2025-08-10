<?php

namespace App\Models;

use SoapClient;
use App\Models\Admin\Log;
use App\Models\Home\Token;
use Hekmatinasser\Verta\Verta;
use App\Models\Admin\permissions\Role;
use App\Models\Admin\permissions\Permission;
use App\Models\Home\Cart;
use App\Models\Home\Item;
use App\Models\Home\Order;
use App\Models\Home\Transaction;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;
    use HasFactory;

    protected $connection = "mysql";

    /** @use HasFactory<\Database\Factories\UserFactory> */
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'password',
        'mobile_verified_at',
        'email_verified_at',
        'isActive',
        'userType',
        'vendor_request'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
        ];
    }

    public function log()
    {
        return $this->belongsToMany(Log::class);
    }

    public function token()
    {
        return $this->belongsToMany(Token::class);
    }

    public static function sendSms($code, $mobile)
    {
        $client = new SoapClient("http://ippanel.com/class/sms/wsdlservice.php?wsdl");
        $user = "";
        $pass = "";
        $fromNum = "+983000505";
        $toNum = $mobile;
        $pattern_code = "139";
        $input_data = array("code" => $code);

        echo $client->sendPatternSms($fromNum, $toNum, $user, $pass, $pattern_code, $input_data);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function carts()
    {
        return $this->belongsToMany(Cart::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class);
    }

    public function transactions()
    {
        return $this->belongsToMany(Transaction::class);
    }

    public function prices()
    {
        return $this->belongsToMany(Price::class);
    }

    public function hasPermission($permission)
    {
        return $this->permissions->contains('title', $permission->title) || $this->hasRole($permission->roles);
    }

    public function hasRole($roles)
    {
        return !! $roles->intersect($this->roles)->all();
    }

    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }

    public function getUpdatedAtAttribute($updated_at)
    {
        $updateDate = new Verta($updated_at);
        $updateDate = $updateDate->format('H:i:s - Y/m/j');
        return $updateDate;
    }

    public function getDeletedAtAttribute($deleted_at)
    {
        $deleteDate = new Verta($deleted_at);
        $deleteDate = $deleteDate->format('H:i:s - Y/m/j');
        return $deleteDate;
    }
}
