<?php

namespace App\Models;

use App\Models\Concerns\BranchScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrintTemplate extends Model
{
    use BranchScoped;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'name', 'template_type', 'paper_size', 'orientation',
        'html_template', 'css_template', 'settings', 'is_default', 'status',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_default' => 'boolean',
    ];
}
