<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->enum('type', ['masuk', 'keluar'])->default('keluar');
            $table->string('color', 7)->default('#0B6B53');
            $table->string('tip', 150)->nullable();
            $table->unsignedBigInteger('default_limit')->default(0);
            $table->boolean('is_fixed')->default(false); // tagihan rutin, tidak dihitung di belanja harian
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->enum('type', ['masuk', 'keluar']);
            $table->unsignedBigInteger('amount');
            $table->string('note', 100);
            $table->date('date');
            $table->timestamps();
            $table->index(['user_id', 'date']);
        });

        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('limit_amount');
            $table->timestamps();
            $table->unique(['user_id', 'category_id']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->string('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('categories');
    }
};
