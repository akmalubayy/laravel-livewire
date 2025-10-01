<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'user_created_id',
        'text',
        'source_type',
        'source_id',
        'action'
    ];

    protected $guarded = ['id'];

    protected $hidden = [];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function activityable() {
        return $this->morphTo(__FUNCTION__, 'source_type','source_id');
    }
}
