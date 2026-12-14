<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('unit', 20);
            $table->decimal('min_stock', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->enum('type', ['masuk', 'keluar']);
            $table->string('plant', 30);
            $table->decimal('quantity', 12, 2);
            $table->date('date');
            $table->string('party'); // supplier (masuk) atau tujuan (keluar)
            $table->string('batch_no', 50)->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('note')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->string('reject_reason')->nullable();
            $table->timestamps();
            $table->index(['material_id', 'plant', 'status']);
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('action', 50);
            $table->string('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('stock_transactions');
        Schema::dropIfExists('materials');
    }
};
