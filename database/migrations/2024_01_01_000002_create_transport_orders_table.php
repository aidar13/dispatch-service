<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('number')->unique();
            $table->string('type');
            $table->string('status')->default('new');
            $table->string('client_name');
            $table->string('address');
            $table->unsignedInteger('weight_kg');
            $table->dateTime('scheduled_from');
            $table->dateTime('scheduled_to');
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'scheduled_from']);
            $table->index(['vehicle_id', 'scheduled_from', 'scheduled_to']);
        });

        Schema::create('order_status_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('transport_order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('transport_orders');
    }
};
