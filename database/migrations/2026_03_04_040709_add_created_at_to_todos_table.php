<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('todos', 'created_at')) {
            return;
        }
        Schema::table('todos', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('todos', 'created_at')) {
            Schema::table('todos', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
    }
};
