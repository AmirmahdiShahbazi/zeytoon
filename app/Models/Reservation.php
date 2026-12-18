<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'در انتظار بررسی',
        self::STATUS_APPROVED => 'تأیید شده',
        self::STATUS_REJECTED => 'رد شده',
        self::STATUS_COMPLETED => 'انجام شده',
        self::STATUS_CANCELLED => 'لغو شده',
    ];

    protected $fillable = [
        'customer_name',
        'phone',
        'guest_count',
        'reservation_date',
        'reservation_time',
        'message',
        'status',
    ];

    protected $casts = [
        'guest_count' => 'integer',
        'reservation_date' => 'date:Y-m-d',
    ];

    protected $appends = ['status_label'];

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? 'نامشخص';
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('customer_name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }
}