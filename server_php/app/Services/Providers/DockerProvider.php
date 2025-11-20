<?php

namespace App\Services\Providers;

use App\Contracts\VirtualizationProvider;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

class DockerProvider implements VirtualizationProvider
{
    protected $config;

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function getType(): string
    {
        return 'docker';
    }

    public function getName(): string
    {
        return 'Docker';
    }

    public function getSupportedInstanceTypes(): array
    {
        return ['container'];
    }

    public function listInstances(): array
    {
        // Implementation using docker ps or API
        $result = Process::run('docker ps --format "{{.ID}}|{{.Names}}|{{.Status}}"');
        if ($result->failed()) {
            return [];
        }
        
        $lines = explode("\n", trim($result->output()));
        $instances = [];
        foreach ($lines as $line) {
            if (empty($line)) continue;
            $parts = explode('|', $line);
            $instances[] = [
                'id' => $parts[0],
                'name' => $parts[1],
                'status' => $parts[2],
            ];
        }
        return $instances;
    }

    public function createInstance(array $config): bool
    {
        // Basic implementation
        $cmd = "docker run -d --name {$config['name']} ";
        if (isset($config['memory'])) {
            $cmd .= "--memory={$config['memory']}m ";
        }
        if (isset($config['cpu'])) {
            $cmd .= "--cpus={$config['cpu']} ";
        }
        $cmd .= $config['image'] ?? 'alpine';
        
        $result = Process::run($cmd);
        return $result->successful();
    }

    public function startInstance(string $id): bool
    {
        return Process::run("docker start $id")->successful();
    }

    public function stopInstance(string $id): bool
    {
        return Process::run("docker stop $id")->successful();
    }

    public function restartInstance(string $id): bool
    {
        return Process::run("docker restart $id")->successful();
    }

    public function deleteInstance(string $id): bool
    {
        return Process::run("docker rm -f $id")->successful();
    }

    public function getInstance(string $id): ?array
    {
        $result = Process::run("docker inspect $id");
        if ($result->failed()) {
            return null;
        }
        return json_decode($result->output(), true)[0] ?? null;
    }

    public function listImages(): array
    {
        $result = Process::run('docker images --format "{{.Repository}}:{{.Tag}}"');
        return explode("\n", trim($result->output()));
    }

    public function pullImage(string $image): bool
    {
        return Process::run("docker pull $image")->successful();
    }

    public function deleteImage(string $id): bool
    {
        return Process::run("docker rmi $id")->successful();
    }

    public function connect(array $config): bool
    {
        // For local docker, always connected if docker is running
        return Process::run('docker info')->successful();
    }

    public function disconnect(): bool
    {
        return true;
    }

    public function isConnected(): bool
    {
        return Process::run('docker info')->successful();
    }

    public function healthCheck(): array
    {
        $connected = $this->isConnected();
        return [
            'status' => $connected ? 'online' : 'offline',
            'message' => $connected ? 'Docker is running' : 'Docker is not running',
        ];
    }

    public function setInstancePassword(string $instanceId, string $password): bool
    {
        // This depends on the container image having a way to set password
        // For example, executing chpasswd
        $cmd = "docker exec $instanceId sh -c 'echo root:$password | chpasswd'";
        return Process::run($cmd)->successful();
    }

    public function resetInstancePassword(string $instanceId): string
    {
        $password = Str::random(12);
        $this->setInstancePassword($instanceId, $password);
        return $password;
    }

    public function executeSshCommand(string $command): string
    {
        // Not applicable for local docker provider usually, unless connecting via SSH
        return '';
    }
}
