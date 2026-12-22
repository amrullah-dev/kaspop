<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\CategoryRemoval;
use App\Http\Requests\SaveCategoryRequest;
use App\Models\Category;
use App\Services\CategoryRemover;
use Illuminate\Http\RedirectResponse;

final class CategoryController extends Controller
{
    public function store(SaveCategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return $this->toSettings('status', 'Kategori ditambahkan.');
    }

    public function update(SaveCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return $this->toSettings('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category, CategoryRemover $remover): RedirectResponse
    {
        return match ($remover->remove($category)) {
            CategoryRemoval::Deleted => $this->toSettings('status', 'Kategori dihapus.'),
            CategoryRemoval::Archived => $this->toSettings('status', 'Kategori diarsipkan. Riwayatnya tetap aman.'),
            CategoryRemoval::LastActive => $this->toSettings('error', "Sisakan minimal satu kategori {$category->type->label()}."),
        };
    }

    public function restore(Category $category): RedirectResponse
    {
        $category->update(['archived_at' => null]);

        return $this->toSettings('status', 'Kategori dipulihkan.');
    }

    private function toSettings(string $key, string $message): RedirectResponse
    {
        return redirect()->route('settings')->with($key, $message);
    }
}
