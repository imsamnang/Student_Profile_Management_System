<?php

namespace App\Support;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * Branch scoping helper.
 *
 * The "active" branch lives in session.  All branch-scoped Eloquent queries
 * read from BranchContext::id() so the rest of the app stays oblivious to
 * the multi-branch implementation.
 */
class BranchContext
{
    public const SESSION_KEY = 'active_branch_id';

    public static function id(): ?int
    {
        $id = Session::get(self::SESSION_KEY);

        return $id ? (int) $id : null;
    }

    public static function branch(): ?Branch
    {
        $id = self::id();

        return $id ? Branch::find($id) : null;
    }

    public static function set(int|string $id): void
    {
        Session::put(self::SESSION_KEY, (int) $id);
    }

    public static function forget(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * Branches the current user is allowed to switch to.  Falls back to all
     * active branches if no user is authenticated (helpful for demo / install).
     */
    public static function availableBranches(): Collection
    {
        $user = Auth::user();

        if ($user && method_exists($user, 'branches')) {
            $branches = $user->branches()->orderBy('sort_order')->orderBy('name_en')->get();
            if ($branches->isNotEmpty()) {
                return $branches;
            }
        }

        return Branch::query()
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name_en')
            ->get();
    }

    /**
     * Resolve and persist a sensible default branch for the current request.
     */
    public static function resolveDefault(): ?Branch
    {
        if (self::id()) {
            return self::branch();
        }

        $available = self::availableBranches();
        $branch = $available->firstWhere('is_main', true) ?? $available->first();

        if ($branch) {
            self::set($branch->id);
        }

        return $branch;
    }
}
