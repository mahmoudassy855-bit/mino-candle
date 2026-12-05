<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    const STATUSES = [
        'new' => 'جديد',
        'contacted' => 'تم التواصل',
        'shipped' => 'اتشحن',
        'done' => 'تم التسليم',
    ];

    protected $fillable = [
        'customer_id', 'customer_name', 'phone', 'city', 'address', 'notes',
        'subtotal', 'shipping', 'total', 'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // رقم الطلب الظاهر للعميل: MC-1022 وهكذا
    public function getNumberAttribute(): string
    {
        return 'MC-' . (1021 + $this->id);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // مرحلة التتبع للعميل: ١ قيد التجهيز، ٢ اتشحن، ٣ اتسلّم
    public function getTrackStepAttribute(): int
    {
        return match ($this->status) {
            'done' => 3,
            'shipped' => 2,
            default => 1,
        };
    }

    public function getTrackLabelAttribute(): string
    {
        return match ($this->status) {
            'done' => 'اتسلّم',
            'shipped' => 'اتشحن',
            default => 'قيد التجهيز',
        };
    }
}
