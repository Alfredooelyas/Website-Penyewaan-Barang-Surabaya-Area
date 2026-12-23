<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'amount',
        'proof_file',
        'status',
        'verified_at'
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime'
        ];
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
