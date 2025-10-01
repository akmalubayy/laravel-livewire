<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'address',
        'category',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $guarded = ['id'];

    protected $hidden = [];

    public function client()
    {
        return $this->hasMany(Client::class, 'id', 'organization_id');
    }
}
