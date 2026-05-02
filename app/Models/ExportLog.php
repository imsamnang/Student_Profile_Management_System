<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'export_type', 'file_path', 'filter_data', 'exported_by', 'exported_at',
    ];

    protected $casts = [
        'filter_data' => 'array',
        'exported_at' => 'datetime',
    ];

    public function exporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exported_by');
    }
}
