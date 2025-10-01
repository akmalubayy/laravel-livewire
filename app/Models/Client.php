<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = [
        'user_assigned_id',
        'organization_id',
        'name',
        'slug',
        'phone',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $hidden = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_assigned_id', 'id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id','id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'id','client_id');
    }

}
