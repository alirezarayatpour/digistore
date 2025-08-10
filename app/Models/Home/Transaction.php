<?php

namespace App\Models\Home;

use App\Models\User;
use Hekmatinasser\Verta\Verta;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $connection = "mysql-products";
    const STATUS_SUCCESS = 2;
    const STATUS_PENDING = 1;
    const STATUS_FAILED  = 0;

    public $table = 'transactions';

    protected $fillable = [ 'payment_id', 'user_id', 'cart_id', 'paid', 'status', 'invoice_details', 'transaction_id', 'transaction_result',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function carts()
    {
        return $this->belongsTo(Cart::class, 'cart_id', 'id');
    }

    public function getInvoiceDetailsAttribute()
    {
        return unserialize($this->attributes['invoice_details']);
    }

    public function setInvoiceDetailsAttribute($value)
    {
        $this->attributes['invoice_details'] = serialize($value);
    }

    public function getTransactionResultsAttribute()
    {
        return unserialize($this->attributes['transaction_result']);
    }

    public function setTransactionResultsAttribute($value)
    {
        $this->attributes['transaction_result'] = serialize($value);
    }

    public function getCreatedAtAttribute($created_at)
    {
        $createDate = new Verta($created_at);
        $createDate = $createDate->format('H:i:s - Y/m/j');
        return $createDate;
    }
}
