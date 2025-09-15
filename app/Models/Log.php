<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    public $timestamps = false; // We already have created_at

    protected $fillable = [
        'user_id',
        'actor_type',
        'actor_name',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'source',
    ];

    protected $casts = [
    'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
