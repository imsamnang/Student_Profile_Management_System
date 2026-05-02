<?php

namespace App\Http\Controllers;

use App\Support\LocaleManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', LocaleManager::SUPPORTED)],
        ]);

        $locale = LocaleManager::set($data['locale']);

        return response()->json([
            'ok' => true,
            'locale' => $locale,
        ]);
    }
}
