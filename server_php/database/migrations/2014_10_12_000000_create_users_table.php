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
            $table->uuid('uuid')->unique();
            $table->string('username', 64)->unique();
            $table->string('password', 128);
            $table->string('nickname', 64)->nullable();
            $table->string('email', 128)->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('telegram', 64)->nullable();
            $table->string('qq', 32)->nullable();
            $table->string('avatar', 255)->nullable();
            
            $table->integer('status')->default(1);
            $table->integer('level')->default(1);
            $table->string('user_type', 16)->default('user');
            
            $table->integer('used_quota')->default(0);
            $table->integer('total_quota')->default(0);
            
            $table->bigInteger('used_traffic')->default(0);
            $table->bigInteger('total_traffic')->default(0);
            $table->timestamp('traffic_reset_at')->nullable();
            $table->boolean('traffic_limited')->default(false);
            
            $table->integer('max_instances')->default(1);
            $table->integer('max_cpu')->default(1);
            $table->integer('max_memory')->default(512);
            $table->integer('max_disk')->default(10240);
            $table->integer('max_bandwidth')->default(100);
            
            $table->string('invite_code', 32)->nullable();
            $table->timestamp('last_login_at')->nullable();
            
            $table->unsignedBigInteger('oauth2_provider_id')->nullable()->index();
            $table->string('oauth2_uid', 255)->nullable()->index();
            $table->string('oauth2_username', 255)->nullable();
            $table->string('oauth2_email', 255)->nullable();
            $table->string('oauth2_avatar', 512)->nullable();
            $table->text('oauth2_extra')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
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
