<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('name');       // Contoh: "Ekspres (Kirim Hari Ini)"
            $table->string('code')->unique(); // Contoh: "EXPRESS", "REG", "SAMEDAY"
            $table->integer('cost');      // Contoh: 25000
            $table->string('estimation'); // Contoh: "6 - 12 Jam" atau "1 Hari"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
