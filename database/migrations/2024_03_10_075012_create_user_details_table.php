<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->integer('age')->default(0)->nullable();
            $table->integer('height_ft')->default(0)->nullable();
            $table->integer('height_in')->default(0)->nullable();
            $table->decimal('weight', 5, 2)->default(0)->nullable();
            $table->string('goal')->default('--')->nullable();
            $table->integer('calorie')->default(0)->nullable();
            $table->string('profile_picture')->nullable()->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('user_details');
    }
};
