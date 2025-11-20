<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instances', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name', 128);
            $table->string('provider_name', 32); // Renamed from 'provider' to avoid confusion
            $table->unsignedBigInteger('provider_id');
            $table->string('status', 32)->nullable();
            $table->string('image', 128)->nullable();
            $table->string('instance_type', 16)->default('container');

            $table->integer('cpu')->default(1);
            $table->bigInteger('memory')->default(512);
            $table->bigInteger('disk')->default(10240);
            $table->integer('bandwidth')->default(10);

            $table->string('network', 64)->nullable();
            $table->string('private_ip', 64)->nullable();
            $table->string('public_ip', 64)->nullable();
            $table->string('ipv6_address', 128)->nullable();
            $table->string('public_ipv6', 128)->nullable();
            $table->integer('ssh_port')->default(22);
            $table->integer('port_range_start')->default(0);
            $table->integer('port_range_end')->default(0);

            $table->string('username', 64)->nullable();
            $table->string('password', 128)->nullable();

            $table->string('os_type', 64)->nullable();
            $table->string('region', 64)->nullable();

            $table->bigInteger('used_traffic_in')->default(0);
            $table->bigInteger('used_traffic_out')->default(0);
            $table->bigInteger('used_traffic')->default(0);
            $table->bigInteger('max_traffic')->default(0);
            $table->boolean('traffic_limited')->default(false);
            $table->string('traffic_limit_reason', 16)->default('');
            $table->string('vnstat_interface', 32)->nullable();

            $table->timestamp('expired_at')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->boolean('soft_deleted')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['name', 'provider_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instances');
    }
};
