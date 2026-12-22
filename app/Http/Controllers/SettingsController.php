<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;

final class SettingsController extends Controller
{
    public function __invoke(): View
    {
        [$active, $archived] = Category::query()
            ->withCount('transactions')
            ->orderBy('id')
            ->get()
            ->partition(fn (Category $category): bool => $category->archived_at === null);

        return view('settings', [
            'activeByType' => $active->groupBy(fn (Category $category): string => $category->type->value),
            'archived' => $archived,
        ]);
    }
}
