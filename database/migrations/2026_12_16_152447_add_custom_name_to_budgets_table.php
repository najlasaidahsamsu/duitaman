<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->change();

            $table->string('custom_name', 100)
                ->nullable()
                ->after('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('budgets', function (Blueprint $table) {
            $table->dropColumn('custom_name');
            $table->foreignId('category_id')
                ->nullable(false)
                ->change();
        });
    }
};
