<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class UserNotification extends Model
{
    use HasUuids;

    protected $table = 'user_notifications';

    protected $fillable = [
        'user_id', 'type', 'title', 'message', 'is_read', 'data'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
    ];
}
