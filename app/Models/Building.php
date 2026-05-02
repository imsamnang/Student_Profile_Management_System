<?php

namespace App\Models;

use App\Models\Concerns\BranchScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model
{
    use BranchScoped;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['branch_id', 'name', 'address_id', 'status'];

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
