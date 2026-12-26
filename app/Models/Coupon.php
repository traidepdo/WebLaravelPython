<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'value'               => 'decimal:2',
        'min_order_amount'    => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'usage_limit'         => 'integer',
        'used_count'          => 'integer',
        'starts_at'           => 'datetime',
        'expires_at'          => 'datetime',
        'is_active'           => 'boolean',
    ];

    /**
     * Kiểm tra mã giảm giá còn hợp lệ với tổng đơn hàng hiện tại không
     */
    public function isValid(float $orderTotal): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && $now->gt($this->expires_at)) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        if ($orderTotal < (float) $this->min_order_amount) {
            return false;
        }

        return true;
    }

    /**
     * Tính số tiền được giảm thực tế (không vượt quá tổng đơn)
     */
    public function calculateDiscount(float $orderTotal): float
    {
        if (! $this->isValid($orderTotal)) {
            return 0;
        }

        if ($this->type === 'percent') {
            $discount = $orderTotal * ((float) $this->value / 100);

            if ($this->max_discount_amount !== null) {
                $discount = min($discount, (float) $this->max_discount_amount);
            }
        } else {
            // type === 'fixed'
            $discount = (float) $this->value;
        }

        return min($discount, $orderTotal);
    }
}
