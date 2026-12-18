<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Display the landing page with upcoming workshops.
     */
    public function index(): Response
    {
        $upcomingItems = Item::query()
            ->published()
            ->upcoming()
            ->with('category')
            ->withCount('activeApplications')
            ->orderBy('starts_at')
            ->limit(6)
            ->get()
            ->map(fn (Item $item): array => $item->summaryData());

        return Inertia::render('Welcome', [
            'upcomingItems' => $upcomingItems,
        ]);
    }
}
