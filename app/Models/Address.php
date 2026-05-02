<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'province_id', 'district_id', 'commune_id', 'village_id',
        'street', 'house_no', 'full_address',
    ];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function commune(): BelongsTo
    {
        return $this->belongsTo(Commune::class);
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function getDisplayAttribute(): string
    {
        if ($this->full_address) {
            return $this->full_address;
        }

        return collect([
            $this->street,
            $this->village?->name_en,
            $this->commune?->name_en,
            $this->district?->name_en,
            $this->province?->name_en,
        ])->filter()->implode(', ');
    }
}
