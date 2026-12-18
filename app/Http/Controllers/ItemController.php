<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    /**
     * Display the public catalog of published items.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->string('search')->trim()->toString(),
            'category_id' => $request->integer('category_id') ?: null,
            'date_from' => $request->date('date_from')?->toDateString(),
            'date_to' => $request->date('date_to')?->toDateString(),
        ];

        $items = Item::query()
            ->published()
            ->with('category')
            ->withCount('activeApplications')
            ->when(
                $filters['search'] !== '',
                fn (Builder $query) => $query->where(
                    fn (Builder $searchQuery) => $searchQuery
                        ->where('title', 'like', '%'.$filters['search'].'%')
                        ->orWhere('description', 'like', '%'.$filters['search'].'%'),
                ),
            )
            ->when(
                $filters['category_id'] !== null,
                fn (Builder $query) => $query->where('category_id', $filters['category_id']),
            )
            ->when(
                $filters['date_from'] !== null,
                fn (Builder $query) => $query->whereDate('starts_at', '>=', $filters['date_from']),
            )
            ->when(
                $filters['date_to'] !== null,
                fn (Builder $query) => $query->whereDate('starts_at', '<=', $filters['date_to']),
            )
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (Item $item): array => $item->summaryData());

        return Inertia::render('items/Index', [
            'items' => $items,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
            'filters' => $filters,
        ]);
    }

    /**
     * Display a single published item.
     */
    public function show(Request $request, Item $item): Response
    {
        abort_unless($item->status === Item::STATUS_PUBLISHED, 404);

        $item->load('category', 'creator');
        $item->loadCount('activeApplications');

        $user = $request->user();
        $hasActiveApplication = $user
            ? $user->applications()
                ->where('item_id', $item->id)
                ->where('status', 'active')
                ->exists()
            : false;

        $availableSpots = $item->availableSpots();

        return Inertia::render('items/Show', [
            'item' => [
                ...$item->summaryData(),
                'description' => $item->description,
                'creator' => [
                    'name' => $item->creator->name,
                ],
            ],
            'hasActiveApplication' => $hasActiveApplication,
            'canApply' => $user
                && ! $hasActiveApplication
                && ! $item->isPast()
                && $availableSpots > 0,
        ]);
    }
}
