<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            $table->string('task_type', 32);
            $table->string('status', 32)->default('pending');
            $table->integer('progress')->default(0);
            
            $table->text('error_message')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->string('status_message', 512)->nullable();
            $table->text('task_data')->nullable();
            
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('estimated_duration')->default(0);
            $table->integer('timeout_duration')->default(1800);
            
            $table->integer('preallocated_cpu')->default(0);
            $table->integer('preallocated_memory')->default(0);
            $table->integer('preallocated_disk')->default(0);
            $table->integer('preallocated_bandwidth')->default(0);
            
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('provider_id')->nullable()->index();
            $table->unsignedBigInteger('instance_id')->nullable()->index();
            
            $table->boolean('can_force_stop')->default(false);
            $table->boolean('is_force_stoppable')->default(true);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
