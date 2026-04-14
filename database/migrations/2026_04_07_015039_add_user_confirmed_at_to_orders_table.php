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
        Schema::table('orders', function (Blueprint $table) {
            // Tambahkan kolom ini agar tidak error 500 lagi
            if (!Schema::hasColumn('orders', 'user_confirmed_at')) {
                $table->timestamp('user_confirmed_at')->nullable()->after('delivered_at');
            }
            if (!Schema::hasColumn('orders', 'rating')) {
                $table->integer('rating')->nullable()->after('status');
            }
            if (!Schema::hasColumn('orders', 'review')) {
                $table->text('review')->nullable()->after('rating');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
