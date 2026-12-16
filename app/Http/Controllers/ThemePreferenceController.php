<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ThemePreferenceController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        abort_unless(config('ui.light_mode_enabled'), 404);

        $validated = $request->validate([
            'theme' => ['required', Rule::in(['dark', 'light'])],
        ]);

        $actor = $request->user('admin') ?? $request->user();
        abort_unless($actor, 401);

        if (Schema::hasColumn($actor->getTable(), 'theme_preference')) {
            $actor->forceFill(['theme_preference' => $validated['theme']])->save();
        }

        return response()->json(['theme' => $validated['theme']]);
    }
}
