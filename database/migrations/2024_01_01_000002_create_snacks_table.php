<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('snacks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('category')->nullable()->comment('Nama kategori (string backup)');
            // FK ke-3: snacks -> categories
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->onDelete('set null');
            $table->float('sugar_per_100g')->default(0);
            $table->float('calories_per_100g')->default(0);
            $table->float('serving_size_g')->default(30);
            $table->float('sugar_per_serving')->default(0);
            $table->float('calories_per_serving')->default(0);
            $table->string('image_url')->nullable();
            $table->text('description')->nullable();
            $table->text('ingredients')->nullable();
            $table->string('barcode')->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('snacks');
    }
};
