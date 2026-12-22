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
        Schema::create('budgets', function (Blueprint $table): void {
            $table->id();
            $table->date('month')->unique();
            $table->unsignedBigInteger('amount');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE budgets ADD CONSTRAINT budgets_amount_check CHECK (amount BETWEEN 1 AND 999999999999)');
        DB::statement('ALTER TABLE budgets ADD CONSTRAINT budgets_month_check CHECK (DAYOFMONTH(month) = 1)');
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
