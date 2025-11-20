<?php

namespace App\Services\Providers;

use App\Contracts\VirtualizationProvider;
use GuzzleHttp\Client;

class ProxmoxProvider implements VirtualizationProvider
{
    protected $client;
    protected $config;
    protected $ticket;
    protected $csrfToken;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->client = new Client([
            'base_uri' => $config['host'] . '/api2/json/',
            'timeout'  => 10,
            'verify' => false,
        ]);
    }

    protected function authenticate()
    {
        // PVE Auth logic
    }

    public function getType(): string
    {
        return 'proxmox';
    }

    public function getName(): string
    {
        return 'Proxmox VE';
    }

    public function getSupportedInstanceTypes(): array
    {
        return ['container', 'vm'];
    }

    public function listInstances(): array
    {
        return [];
    }

    public function createInstance(array $config): bool
    {
        return false;
    }

    public function startInstance(string $id): bool
    {
        return false;
    }

    public function stopInstance(string $id): bool
    {
        return false;
    }

    public function restartInstance(string $id): bool
    {
        return false;
    }

    public function deleteInstance(string $id): bool
    {
        return false;
    }

    public function getInstance(string $id): ?array
    {
        return null;
    }

    public function listImages(): array
    {
        return [];
    }

    public function pullImage(string $image): bool
    {
        return false;
    }

    public function deleteImage(string $id): bool
    {
        return false;
    }

    public function connect(array $config): bool
    {
        return true;
    }

    public function disconnect(): bool
    {
        return true;
    }

    public function isConnected(): bool
    {
        return true;
    }

    public function healthCheck(): array
    {
        return ['status' => 'unknown', 'message' => 'Not implemented'];
    }

    public function setInstancePassword(string $instanceId, string $password): bool
    {
        return false;
    }

    public function resetInstancePassword(string $instanceId): string
    {
        return "";
    }

    public function executeSshCommand(string $command): string
    {
        return "";
    }
}
