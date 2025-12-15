<?php

// app/Models/Store.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'slug', 'description', 'logo', 'banner',
        'phone', 'address', 'city', 'province', 'postal_code', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasManyThrough(Order::class, Product::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function getTotalEarningsAttribute()
    {
        return Order::whereHas('items.product', function($query) {
            $query->where('store_id', $this->id);
        })->where('payment_status', 'paid')->sum('store_earning');
    }

    public function getPendingEarningsAttribute()
    {
        return Order::whereHas('items.product', function($query) {
            $query->where('store_id', $this->id);
        })
        ->where('payment_status', 'paid')
        ->whereIn('status', ['pending', 'processing', 'shipped'])
        ->sum('store_earning');
    }

    public function getAvailableBalanceAttribute()
    {
        $totalEarnings = $this->total_earnings;
        $withdrawnAmount = $this->withdrawals()->where('status', 'completed')->sum('amount');
        return $totalEarnings - $withdrawnAmount;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
