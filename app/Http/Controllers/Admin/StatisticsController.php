<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class StatisticsController extends Controller
{
    /**
     * Display the administration statistics.
     */
    public function index(): Response
    {
        $topItems = Item::query()
            ->with('category')
            ->withCount('activeApplications')
            ->orderByDesc('active_applications_count')
            ->orderBy('starts_at')
            ->limit(5)
            ->get()
            ->map(fn (Item $item): array => [
                'id' => $item->id,
                'title' => $item->title,
                'status' => $item->status,
                'status_label' => $item->statusLabel(),
                'starts_at' => $item->starts_at->toIso8601String(),
                'capacity' => $item->capacity,
                'active_applications_count' => (int) $item->active_applications_count,
                'available_spots' => $item->availableSpots(),
                'category' => [
                    'id' => $item->category->id,
                    'name' => $item->category->name,
                ],
            ]);

        return Inertia::render('admin/Statistics', [
            'stats' => [
                'total_items' => Item::query()->count(),
                'published_items' => Item::query()->where('status', Item::STATUS_PUBLISHED)->count(),
                'users' => User::query()->count(),
                'active_applications' => Application::query()->where('status', Application::STATUS_ACTIVE)->count(),
            ],
            'topItems' => $topItems,
        ]);
    }
}
