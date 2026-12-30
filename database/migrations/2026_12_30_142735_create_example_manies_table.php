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
        Schema::create('example_manys', function (Blueprint $table) {
            $table->foreignId('example_model_id')->constrained('example_models')->onDelete('cascade');
            $table->foreignId('many_id')->constrained('manys')->onDelete('cascade');
            $table->primary(['example_model_id', 'many_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('example_manys');
    }
};
