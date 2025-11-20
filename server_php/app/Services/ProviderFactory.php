<?php

namespace App\Services;

use App\Models\Provider;
use App\Contracts\VirtualizationProvider;
use App\Services\Providers\DockerProvider;
use App\Services\Providers\LxdProvider;
use App\Services\Providers\ProxmoxProvider;
use Exception;

class ProviderFactory
{
    public static function create(Provider $provider): VirtualizationProvider
    {
        $config = [
            'host' => $provider->endpoint,
            'port' => $provider->ssh_port,
            'username' => $provider->username,
            'password' => $provider->password,
            'private_key' => $provider->ssh_key,
            'cert_path' => $provider->cert_path,
            'key_path' => $provider->key_path,
            'ca_cert_path' => $provider->ca_cert_path,
            'token' => $provider->token,
        ];

        switch ($provider->type) {
            case 'docker':
                return new DockerProvider($config);
            case 'lxd':
            case 'incus':
                return new LxdProvider($config);
            case 'proxmox':
                return new ProxmoxProvider($config);
            default:
                throw new Exception("Unsupported provider type: {$provider->type}");
        }
    }
}
