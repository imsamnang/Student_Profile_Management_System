<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentCard extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'student_id', 'template_id', 'card_no', 'issue_date', 'expire_date',
        'qr_code', 'barcode', 'status', 'issued_by', 'printed_at', 'print_count',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expire_date' => 'date',
        'printed_at' => 'datetime',
        'print_count' => 'integer',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(PrintTemplate::class, 'template_id');
    }
}
