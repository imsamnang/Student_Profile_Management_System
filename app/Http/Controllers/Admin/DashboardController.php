<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\SchoolClass;
use App\Models\Staff;
use App\Models\Student;
use App\Support\BranchContext;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $branchId = BranchContext::id();

        $stats = [
            'branches' => Branch::count(),
            'students' => Student::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->count(),
            'staff' => Staff::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->count(),
            'classes' => SchoolClass::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId))->count(),
        ];

        $branch = BranchContext::branch();

        return view('admin.dashboard', compact('stats', 'branch'));
    }
}
