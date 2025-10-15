<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::create('signals', function (Blueprint $table) {
            $table->id();
             $table->string('image')->nullable();
            $table->string('pair_name')->nullable();
             $table->string('entry_range')->nullable();
            $table->string('take_profit')->nullable();
            $table->string('stop_loss')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signals');
    }
};
