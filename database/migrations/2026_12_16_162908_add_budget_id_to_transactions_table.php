<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('budget_id')
                ->nullable()
                ->after('category_id')
                ->constrained('budgets')
                ->nullOnDelete();

            $table->foreignId('category_id')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('budget_id');

            $table->foreignId('category_id')
                ->nullable(false)
                ->change();
        });
    }
};
