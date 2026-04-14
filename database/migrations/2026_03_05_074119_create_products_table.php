<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // relasi ke kategori
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // data utama produk
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // harga dasar (variant bisa override)
            $table->decimal('base_price', 12, 2);

            // informasi pengiriman
            $table->integer('weight')->nullable(); // gram

            // dimensi furniture
            $table->integer('length')->nullable(); // cm
            $table->integer('width')->nullable();  // cm
            $table->integer('height')->nullable(); // cm

            // bahan furniture
            $table->string('material')->nullable();

            // status tampil di toko
            $table->enum('status', ['active','inactive'])
                  ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};