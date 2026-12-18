<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    /**
     * Submit an application for the given item.
     */
    public function store(Request $request, Item $item): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $item): void {
            /** @var Item $locked */
            $locked = Item::query()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== Item::STATUS_PUBLISHED) {
                throw ValidationException::withMessages([
                    'application' => 'Заявку можна подати лише на опублікований об’єкт.',
                ]);
            }

            if ($locked->starts_at->isPast()) {
                throw ValidationException::withMessages([
                    'application' => 'Не можна подати заявку на подію, що вже розпочалася.',
                ]);
            }

            $application = Application::query()
                ->where('user_id', $user->id)
                ->where('item_id', $locked->id)
                ->first();

            if ($application?->status === Application::STATUS_ACTIVE) {
                return;
            }

            $activeCount = $locked->activeApplications()->count();

            if ($activeCount >= $locked->capacity) {
                throw ValidationException::withMessages([
                    'application' => 'На жаль, усі місця вже зайняті.',
                ]);
            }

            if ($application) {
                $application->update(['status' => Application::STATUS_ACTIVE]);

                return;
            }

            Application::query()->create([
                'user_id' => $user->id,
                'item_id' => $locked->id,
                'status' => Application::STATUS_ACTIVE,
            ]);
        });

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Заявку успішно подано.',
        ]);

        return back();
    }

    /**
     * Cancel the authenticated user's application for the given item.
     */
    public function destroy(Request $request, Item $item): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $item): void {
            Item::query()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $application = Application::query()
                ->where('user_id', $user->id)
                ->where('item_id', $item->id)
                ->where('status', Application::STATUS_ACTIVE)
                ->first();

            if (! $application) {
                throw ValidationException::withMessages([
                    'application' => 'Активної заявки для цього об’єкта не знайдено.',
                ]);
            }

            $application->update(['status' => Application::STATUS_CANCELLED]);
        });

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Заявку скасовано.',
        ]);

        return back();
    }
}
