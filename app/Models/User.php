<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $fillable = [
        'email',
        'industry',
        'password',
        'companyname',
        'role',
        'phone',
        'company_id',
        'logo_path',
        'country_id',
        'state_id',
        'city_id',
        'street_address',
        'postal_code'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($user) {
            if ($user->is_activated && is_null($user->email_verified_at)) {
                $user->email_verified_at = now();
            }
        });

        // Ensure each user has a wallet upon creation
        static::created(function (User $user) {
            // Use transaction to avoid race conditions on concurrent events
            DB::transaction(function () use ($user) {
                if (!$user->wallet()->exists()) {
                    $user->wallet()->create(['balance' => 0]);
                }
            });
        });
    }

    public function products()
    {
        return $this->hasMany(Products::class, 'seller_id');
    }

    public function primaryContact()
    {
        return $this->hasOne(Contacts::class, 'user_id')->where('type', 'primary');
    }

    public function secondaryContact()
    {
        return $this->hasOne(Contacts::class, 'user_id')->where('type', 'secondary');
    }

     public function contacts()
    {
        return $this->hasMany(Contacts::class, 'user_id');
    }

        public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

public function getFullAddressAttribute()
{
    $parts = [];

    if ($this->street_address) {
        $parts[] = $this->street_address;
    }
    if ($this->city) {
        $parts[] = $this->city->name;
    }
    if ($this->state) {
        $parts[] = $this->state->name;
    }
    if ($this->country) {
        $parts[] = $this->country->name;
    }
    if ($this->postal_code) {
        $parts[] = $this->postal_code;
    }

    return implode(', ', $parts);
}

    public function buyerOrders()
{
    return $this->hasMany(Order::class, 'buyer_id');
}

public function sellerOrders()
{
    return $this->hasMany(Order::class, 'seller_id');
}

    /**
     * Wallet relationship
     */
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * Wallet transactions relationship
     */
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
