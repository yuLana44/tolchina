<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 20);
            $table->unsignedTinyInteger('hours')->default(1); // 1, 2, 3, 4
            $table->foreignId('skate_id')->nullable()->constrained('skates')->nullOnDelete();
            $table->unsignedInteger('amount'); // копейки или рубли — в копейках для ЮKassa
            $table->string('yookassa_payment_id')->nullable()->unique();
            $table->string('status')->default('pending'); // pending, succeeded, canceled, failed
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
