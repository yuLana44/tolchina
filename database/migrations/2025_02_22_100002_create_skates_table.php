<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skate_model_id')->constrained('skate_models')->cascadeOnDelete();
            $table->unsignedSmallInteger('size');
            $table->unsignedInteger('quantity')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skates');
    }
};
