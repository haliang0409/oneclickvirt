<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invite_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->integer('status')->default(0); // 0: Unused, 1: Used
            $table->unsignedBigInteger('user_id')->nullable(); // Used by
            $table->unsignedBigInteger('created_by')->default(0); // Admin ID
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invite_codes');
    }
};
