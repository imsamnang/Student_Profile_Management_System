<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    use HasFactory;

    protected $fillable = ['name_kh', 'name_en', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];
}
