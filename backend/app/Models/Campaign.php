<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Campaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'banner_image',
        'start_date',
        'end_date',
        'is_special',
        'status',
        'discount_percentage',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_special' => 'boolean',
        'discount_percentage' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($campaign) {
            if (empty($campaign->slug)) {
                $campaign->slug = Str::slug($campaign->title);
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'ACTIVE' &&
               Carbon::now()->between($this->start_date, $this->end_date);
    }

    public function isUpcoming(): bool
    {
        return $this->status === 'SCHEDULED' &&
               Carbon::now()->lt($this->start_date);
    }

    public function hasEnded(): bool
    {
        return Carbon::now()->gt($this->end_date);
    }

    public function getRemainingTimeAttribute(): ?int
    {
        if ($this->hasEnded()) {
            return 0;
        }

        return Carbon::now()->diffInSeconds($this->end_date);
    }
}
