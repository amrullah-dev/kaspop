<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 10);
            $table->string('name', 40);
            $table->string('icon', 40);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->unique(['type', 'name']);
            // Dirujuk foreign key gabungan di tabel transactions.
            $table->unique(['id', 'type']);
        });

        DB::statement("ALTER TABLE categories ADD CONSTRAINT categories_type_check CHECK (type IN ('income', 'expense'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
