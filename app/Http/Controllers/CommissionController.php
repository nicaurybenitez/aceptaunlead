<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use Illuminate\Http\Request;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Commission::where('user_id', $user->id)
            ->with(['lead']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->orderBy('created_at', 'desc')->paginate(20);

        // Stats
        $stats = [
            'pending' => Commission::where('user_id', $user->id)->where('status', 'pending')->sum('amount'),
            'approved' => Commission::where('user_id', $user->id)->where('status', 'approved')->sum('amount'),
            'paid' => Commission::where('user_id', $user->id)->where('status', 'paid')->sum('amount'),
            'total' => Commission::where('user_id', $user->id)->whereIn('status', ['pending', 'approved', 'paid'])->sum('amount'),
        ];

        return view('commissions.index', compact('commissions', 'stats'));
    }
}
