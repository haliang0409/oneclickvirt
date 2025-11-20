<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name', 64)->unique();
            $table->string('type', 32); // docker, lxd, incus, proxmox
            $table->string('endpoint', 255)->nullable();
            $table->string('port_ip', 255)->nullable();
            $table->integer('ssh_port')->default(22);
            $table->string('username', 128)->nullable();
            $table->string('password', 255)->nullable();
            $table->text('ssh_key')->nullable();
            $table->string('token', 255)->nullable();
            $table->text('config')->nullable();

            $table->string('status', 16)->default('active');
            $table->string('region', 64)->nullable();
            $table->string('country', 64)->nullable();
            $table->string('country_code', 8)->nullable();
            $table->string('city', 64)->nullable();

            $table->boolean('container_enabled')->default(true);
            $table->boolean('virtual_machine_enabled')->default(false);
            $table->string('supported_types', 128)->nullable();
            $table->boolean('allow_claim')->default(true);

            $table->string('ipv4_port_mapping_method', 16)->default('device_proxy');
            $table->string('ipv6_port_mapping_method', 16)->default('device_proxy');

            $table->integer('used_quota')->default(0);
            $table->integer('total_quota')->default(0);
            $table->string('architecture', 16)->default('amd64');
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_frozen')->default(false);

            $table->string('storage_pool', 64)->default('local');
            
            // Certs
            $table->string('cert_path', 512)->nullable();
            $table->string('key_path', 512)->nullable();
            $table->string('ca_cert_path', 512)->nullable();
            $table->string('cert_fingerprint', 128)->nullable();
            
            $table->string('api_status', 16)->default('unknown');
            $table->string('ssh_status', 16)->default('unknown');
            $table->timestamp('last_api_check')->nullable();
            $table->timestamp('last_ssh_check')->nullable();

            // Config management
            $table->text('auth_config')->nullable();
            $table->integer('config_version')->default(0);
            $table->boolean('auto_configured')->default(false);
            $table->timestamp('last_config_update')->nullable();
            $table->string('config_backup_path', 512)->nullable();
            $table->text('cert_content')->nullable();
            $table->text('key_content')->nullable();
            $table->text('token_content')->nullable();

            // Node resources
            $table->integer('node_cpu_cores')->default(0);
            $table->bigInteger('node_memory_total')->default(0);
            $table->bigInteger('node_disk_total')->default(0);

            // Concurrency
            $table->boolean('allow_concurrent_tasks')->default(false);
            $table->integer('max_concurrent_tasks')->default(1);

            // SSH Config
            $table->integer('ssh_connect_timeout')->default(30);
            $table->integer('ssh_execute_timeout')->default(300);

            // Task Config
            $table->integer('task_poll_interval')->default(60);
            $table->boolean('enable_task_polling')->default(true);
            $table->string('execution_rule', 16)->default('auto');

            $table->integer('max_container_instances')->default(0);
            $table->integer('max_vm_instances')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
