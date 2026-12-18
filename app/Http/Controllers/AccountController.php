<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    /**
     * Display the signed in user's account overview.
     */
    public function edit(Request $request): Response
    {
        $user = $request->user();

        $applications = $user->applications()
            ->with('item')
            ->latest()
            ->get()
            ->map(fn (Application $application): array => [
                'id' => $application->id,
                'item_id' => $application->item->id,
                'item_title' => $application->item->title,
                'item_starts_at' => $application->item->starts_at->toIso8601String(),
                'created_at' => $application->created_at?->toIso8601String(),
                'status' => $application->status,
                'status_label' => $application->statusLabel(),
            ]);

        return Inertia::render('Account', [
            'roleLabel' => $user->roleLabel(),
            'capabilities' => $user->capabilities(),
            'memberSince' => $user->created_at?->toIso8601String(),
            'verified' => $user->hasVerifiedEmail(),
            'applications' => $applications,
        ]);
    }
}
