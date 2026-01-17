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
        Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('mobile')->nullable();
        $table->string('country')->nullable();
        $table->string('state')->nullable();
        $table->json('skills')->nullable();
        $table->enum('role',['admin','seller'])->default('seller');
        $table->string('api_token',80)->nullable()->unique(); //
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
