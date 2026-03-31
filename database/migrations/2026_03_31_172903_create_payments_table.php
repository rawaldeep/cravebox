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
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained()->cascadeOnDelete();
            $table->string('mollie_id')->unique()->nullable();
            $table->string('status')->default('open');
            $table->string('method')->nullable(); // bancontact, ideal, visa etc
            $table->decimal('amount', 10, 2);
            $table->timestamp('paid_at')->nullable();
            $table->json('meta')->nullable(); // full Mollie response snapshot
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
