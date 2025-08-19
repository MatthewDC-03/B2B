<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transactions extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'wallet_id',
        'amount',
        'type',
        'created_at',
    ];
}
