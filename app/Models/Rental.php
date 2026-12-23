<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    // Status yang membuat tanggal dianggap sudah terisi
    public const BLOCKING = [
        'approved',
        'paid',
        'ongoing',
    ];

    protected $fillable = [
        'item_id',
        'renter_id',
        'start_date',
        'end_date',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    // Relasi ke barang
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    // Relasi ke penyewa
    public function renter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    // Relasi untuk pengecekan pembayaran oleh Anggota D
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Mengecek apakah tanggal sudah terisi
    public static function isBooked(
        int $itemId,
        $start,
        $end
    ): bool {
        return static::where('item_id', $itemId)
            ->whereIn('status', self::BLOCKING)
            ->whereDate('start_date', '<=', $end)
            ->whereDate('end_date', '>=', $start)
            ->exists();
    }
}
