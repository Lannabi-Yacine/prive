<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'firebase_uid',
        'email',
        'name',
        'phone',
        'role',
        'is_active',
        'notifications_enabled',
        'order_notifications',
        'campaign_notifications',
        'promotional_notifications',
    ];

    protected $hidden = [
        'firebase_uid',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'notifications_enabled' => 'boolean',
        'order_notifications' => 'boolean',
        'campaign_notifications' => 'boolean',
        'promotional_notifications' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(UserDevice::class);
    }

    public function activeDevices(): HasMany
    {
        return $this->hasMany(UserDevice::class)->where('is_active', true);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'ADMIN';
    }

    public function isUser(): bool
    {
        return $this->role === 'USER';
    }

    public function canReceiveNotifications(): bool
    {
        return $this->notifications_enabled && $this->is_active;
    }

    public function canReceiveOrderNotifications(): bool
    {
        return $this->canReceiveNotifications() && $this->order_notifications;
    }

    public function canReceiveCampaignNotifications(): bool
    {
        return $this->canReceiveNotifications() && $this->campaign_notifications;
    }

    public function canReceivePromotionalNotifications(): bool
    {
        return $this->canReceiveNotifications() && $this->promotional_notifications;
    }
}
