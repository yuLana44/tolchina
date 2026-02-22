<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUCCEEDED = 'succeeded';
    public const STATUS_CANCELED = 'canceled';
    public const STATUS_FAILED = 'failed';

    public const TICKET_PRICE = 300;
    public const SKATE_PRICE_PER_HOUR = 150;

    protected $fillable = [
        'full_name',
        'phone',
        'hours',
        'skate_id',
        'amount',
        'yookassa_payment_id',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function skate(): BelongsTo
    {
        return $this->belongsTo(Skate::class);
    }

    public static function calculateAmount(int $hours, ?int $skateId): int
    {
        $total = self::TICKET_PRICE;
        if ($skateId) {
            $total += $hours * self::SKATE_PRICE_PER_HOUR;
        }
        return $total;
    }
}
