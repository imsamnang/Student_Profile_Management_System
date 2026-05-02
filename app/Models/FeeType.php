<?php

namespace App\Models;

use App\Models\Concerns\BranchScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeType extends Model
{
    use BranchScoped;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['branch_id', 'name', 'amount', 'status'];

    protected $casts = ['amount' => 'decimal:2'];
}
