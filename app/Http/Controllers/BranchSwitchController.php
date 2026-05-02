<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Support\BranchContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BranchSwitchController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ]);

        $branch = Branch::findOrFail($data['branch_id']);
        BranchContext::set($branch->id);

        return response()->json([
            'ok' => true,
            'branch_id' => $branch->id,
            'branch' => [
                'id' => $branch->id,
                'code' => $branch->code,
                'name_en' => $branch->name_en,
                'name_kh' => $branch->name_kh,
            ],
        ]);
    }
}
