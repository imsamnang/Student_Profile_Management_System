<?php

namespace App\Models\Concerns;

use App\Models\Branch;
use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Trait for models that carry a branch_id column.
 *
 * - Auto-fills branch_id on create from the active branch context.
 * - Provides scopeForCurrentBranch() to filter by the active branch.
 * - Provides a branch() relationship.
 */
trait BranchScoped
{
    public static function bootBranchScoped(): void
    {
        static::creating(function ($model) {
            if (! $model->getAttribute('branch_id') && BranchContext::id()) {
                $model->setAttribute('branch_id', BranchContext::id());
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function scopeForCurrentBranch(Builder $query, ?int $branchId = null): Builder
    {
        $branchId = $branchId ?? BranchContext::id();

        if ($branchId) {
            return $query->where($this->getTable().'.branch_id', $branchId);
        }

        return $query;
    }
}
