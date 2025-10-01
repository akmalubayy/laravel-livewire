<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = [
        'client_id',
        'product_id',
        'domain',
        'application_date',
        'date_issued',
        'expired_date',
    ];

    protected $dates = [
        'application_date',
        'date_issued',
        'expired_date',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id','id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id','id');
    }

    public function status()
    {
        $status = '';

        if($this->expired_date <= Carbon::today()) {
           $status = 'Expired';
        } else {
            $status = 'Active';
        }

        return $status;
    }

    public function searchStatus()
    {
        return $this->status();
    }
}
