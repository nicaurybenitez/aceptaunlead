<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Lead;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function store(Request $request, Lead $lead)
    {
        $user = auth()->user();

        if (!$user->hasRole(UserRole::ADMIN)) {
            $canAccess = false;
            if ($user->hasRole(UserRole::SENIOR) && ($lead->senior_id === $user->id || $lead->isAvailable())) {
                $canAccess = true;
            }
            if ($user->hasRole(UserRole::JUNIOR) && $lead->junior_id === $user->id) {
                $canAccess = true;
            }
            if (!$canAccess) {
                abort(403);
            }
        }

        $validated = $request->validate([
            'content' => 'required|string|max:10000',
        ]);

        $lead->notes()->create([
            'author_id' => $user->id,
            'author_role' => $user->role->value,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Nota agregada.');
    }
}
