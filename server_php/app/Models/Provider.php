<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Provider extends Model
{
    use SoftDeletes;

    protected $table = 'providers';

    protected $fillable = [
        'uuid',
        'name',
        'type',
        'endpoint',
        'port_ip',
        'ssh_port',
        'username',
        'password',
        'ssh_key',
        'token',
        'config',
        'status',
        'region',
        'country',
        'country_code',
        'city',
        'container_enabled',
        'virtual_machine_enabled',
        'supported_types',
        'allow_claim',
        'ipv4_port_mapping_method',
        'ipv6_port_mapping_method',
        'used_quota',
        'total_quota',
        'architecture',
        'expires_at',
        'is_frozen',
        'storage_pool',
        'cert_path',
        'key_path',
        'ca_cert_path',
        'cert_fingerprint',
        'api_status',
        'ssh_status',
        'last_api_check',
        'last_ssh_check',
        'auth_config',
        'config_version',
        'auto_configured',
        'last_config_update',
        'config_backup_path',
        'cert_content',
        'key_content',
        'token_content',
        'node_cpu_cores',
        'node_memory_total',
        'node_disk_total',
        'allow_concurrent_tasks',
        'max_concurrent_tasks',
        'ssh_connect_timeout',
        'ssh_execute_timeout',
        'task_poll_interval',
        'enable_task_polling',
        'execution_rule',
        'max_container_instances',
        'max_vm_instances',
    ];

    protected $hidden = [
        'password',
        'ssh_key',
        'token',
        'auth_config',
        'cert_content',
        'key_content',
        'token_content',
    ];

    protected $casts = [
        'container_enabled' => 'boolean',
        'virtual_machine_enabled' => 'boolean',
        'allow_claim' => 'boolean',
        'is_frozen' => 'boolean',
        'auto_configured' => 'boolean',
        'allow_concurrent_tasks' => 'boolean',
        'enable_task_polling' => 'boolean',
        'expires_at' => 'datetime',
        'last_api_check' => 'datetime',
        'last_ssh_check' => 'datetime',
        'last_config_update' => 'datetime',
    ];
}
