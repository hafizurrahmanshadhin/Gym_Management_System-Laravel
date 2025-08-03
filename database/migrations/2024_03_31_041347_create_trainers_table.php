<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trainner_nutrition_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('slug');
            $table->string('position')->nullable();
            $table->string('image')->nullable();
            $table->longText('about')->nullable();
            $table->longText('qualification')->nullable();
            $table->string('duration')->nullable();
            $table->longText('workout_plan')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('trainers');
    }
};
