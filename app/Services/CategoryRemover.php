<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\CategoryRemoval;
use App\Models\Category;

final class CategoryRemover
{
    /** Kategori yang sudah dipakai diarsipkan supaya riwayat transaksi tetap utuh. */
    public function remove(Category $category): CategoryRemoval
    {
        if ($this->isLastActive($category)) {
            return CategoryRemoval::LastActive;
        }

        if ($category->transactions()->exists()) {
            $category->update(['archived_at' => $category->archived_at ?? now()]);

            return CategoryRemoval::Archived;
        }

        $category->delete();

        return CategoryRemoval::Deleted;
    }

    /** Tanpa kategori aktif, transaksi jenis itu tidak bisa dicatat lagi. */
    private function isLastActive(Category $category): bool
    {
        return $category->archived_at === null
            && Category::query()->active()->where('type', $category->type)->whereKeyNot($category->id)->doesntExist();
    }
}
