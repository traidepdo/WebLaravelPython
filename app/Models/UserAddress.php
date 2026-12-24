<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipient_name',
        'recipient_phone',
        'province',
        'district',
        'ward',
        'street_address',
        'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper lấy chuỗi địa chỉ đầy đủ để hiển thị cho gọn ở trang /cart
    public function getFullAddressAttribute(): string
    {
        return "{$this->street_address}, {$this->ward}, {$this->district}, {$this->province}";
    }
}
