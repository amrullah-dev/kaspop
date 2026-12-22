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
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('type', 10);
            $table->string('title', 80);
            $table->unsignedBigInteger('amount');
            $table->date('date');
            $table->string('note', 200)->nullable();
            $table->timestamps();

            $table->index('date');
            // Jenis transaksi harus sama dengan jenis kategorinya.
            $table->foreign(['category_id', 'type'])
                ->references(['id', 'type'])
                ->on('categories')
                ->restrictOnDelete()
                ->restrictOnUpdate();
        });

        DB::statement('ALTER TABLE transactions ADD CONSTRAINT transactions_amount_check CHECK (amount BETWEEN 1 AND 999999999999)');
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
