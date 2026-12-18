<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreItemRequest;
use App\Http\Requests\Admin\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    /**
     * Display all items in the administration panel.
     */
    public function index(): Response
    {
        $items = Item::query()
            ->with('category')
            ->withCount(['applications', 'activeApplications'])
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Item $item): array => [
                'id' => $item->id,
                'title' => $item->title,
                'status' => $item->status,
                'status_label' => $item->statusLabel(),
                'starts_at' => $item->starts_at->toIso8601String(),
                'capacity' => $item->capacity,
                'image_url' => $item->image_url,
                'category' => [
                    'id' => $item->category->id,
                    'name' => $item->category->name,
                ],
                'applications_count' => (int) $item->applications_count,
                'active_applications_count' => (int) $item->active_applications_count,
            ]);

        return Inertia::render('admin/items/Index', [
            'items' => $items,
        ]);
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(): Response
    {
        return Inertia::render('admin/items/Create', [
            'categories' => $this->categories(),
            'old' => session()->getOldInput(),
        ]);
    }

    /**
     * Store a newly created item.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        unset($data['image']);

        $item = Item::query()->create($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Об’єкт «{$item->title}» створено.",
        ]);

        return to_route('admin.items.index');
    }

    /**
     * Show the form for editing the given item.
     */
    public function edit(Item $item): Response
    {
        return Inertia::render('admin/items/Edit', [
            'item' => [
                'id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'category_id' => $item->category_id,
                'starts_at' => $item->starts_at->format('Y-m-d\TH:i'),
                'ends_at' => $item->ends_at->format('Y-m-d\TH:i'),
                'capacity' => $item->capacity,
                'status' => $item->status,
                'image_url' => $item->image_url,
                'active_applications_count' => $item->activeApplications()->count(),
            ],
            'categories' => $this->categories(),
            'old' => session()->getOldInput(),
        ]);
    }

    /**
     * Update the given item.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }

            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        unset($data['image']);

        $item->update($data);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Об’єкт «{$item->title}» оновлено.",
        ]);

        return to_route('admin.items.index');
    }

    /**
     * Delete the item, or archive it when applications exist.
     */
    public function destroy(Item $item): RedirectResponse
    {
        if ($item->applications()->exists()) {
            $item->update(['status' => Item::STATUS_ARCHIVED]);

            Inertia::flash('toast', [
                'type' => 'warning',
                'message' => "Об’єкт «{$item->title}» має заявки, тому його переведено в архів.",
            ]);

            return back();
        }

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $title = $item->title;
        $item->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Об’єкт «{$title}» видалено.",
        ]);

        return back();
    }

    /**
     * Display applications submitted for the given item.
     */
    public function applications(Item $item): Response
    {
        $item->load('category');

        $applications = $item->applications()
            ->with('user')
            ->latest()
            ->get()
            ->map(fn ($application): array => [
                'id' => $application->id,
                'user_name' => $application->user->name,
                'user_email' => $application->user->email,
                'status' => $application->status,
                'status_label' => $application->statusLabel(),
                'created_at' => $application->created_at?->toIso8601String(),
            ]);

        return Inertia::render('admin/items/Applications', [
            'item' => [
                'id' => $item->id,
                'title' => $item->title,
                'status' => $item->status,
                'status_label' => $item->statusLabel(),
                'starts_at' => $item->starts_at->toIso8601String(),
                'capacity' => $item->capacity,
                'active_applications_count' => $item->activeApplications()->count(),
                'category' => [
                    'id' => $item->category->id,
                    'name' => $item->category->name,
                ],
            ],
            'applications' => $applications,
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function categories(): Collection
    {
        return Category::query()->orderBy('name')->get(['id', 'name', 'slug']);
    }
}
