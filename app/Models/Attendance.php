<?php

namespace App\Models;

use App\Models\Concerns\BranchScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use BranchScoped;
    use HasFactory;

    protected $fillable = [
        'branch_id', 'attendable_type', 'attendable_id', 'class_id',
        'date', 'status', 'check_in_time', 'check_out_time',
        'note', 'recorded_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
