<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sugar_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('snack_id')->nullable()->constrained()->onDelete('set null');
            $table->string('snack_name')->comment('Disimpan jika snack dihapus');
            $table->float('amount_g')->default(100)->comment('jumlah yang dimakan dalam gram');
            $table->float('total_sugar')->comment('total gula yang dikonsumsi');
            $table->float('total_calories')->default(0)->comment('total kalori yang dikonsumsi');
            $table->timestamp('consumed_at')->useCurrent();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'consumed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sugar_logs');
    }
};
