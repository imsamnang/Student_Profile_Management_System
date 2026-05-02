<?php

namespace App\Models;

use App\Models\Concerns\BranchScoped;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use BranchScoped;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'student_code', 'khmer_name', 'latin_name',
        'gender_id', 'date_of_birth', 'birth_place_id', 'current_address_id',
        'phone', 'email', 'photo_path', 'status', 'note',
        'created_by', 'updated_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

    public function birthPlace(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'birth_place_id');
    }

    public function currentAddress(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'current_address_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'student_guardians')
            ->withPivot(['relationship', 'is_primary'])
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(StudentFile::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(StudentCard::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(StudentCertificate::class);
    }

    public function diplomas(): HasMany
    {
        return $this->hasMany(StudentDiploma::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(StudentInvoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function roomAssignments(): HasMany
    {
        return $this->hasMany(StudentRoomAssignment::class);
    }
}
