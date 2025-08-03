<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 50);
            $table->string('last_name', 50)->nullable();
            $table->string('email', 100)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('password', 1000)->nullable();
            $table->enum('gender', ['male', 'female', 'others'])->nullable();
            $table->string('phone_number', 25)->nullable();
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->enum('text_alert', ['1', '0'])->default('1')->comment('1 = true, 0 = false');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('google_id')->nullable();
            $table->string('facebook_id')->nullable();
            $table->unsignedBigInteger('last_question_answered')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('users');
    }
};
