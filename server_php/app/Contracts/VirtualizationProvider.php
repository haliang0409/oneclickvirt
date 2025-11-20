<?php

namespace App\Contracts;

interface VirtualizationProvider
{
    // Basic Info
    public function getType(): string;
    public function getName(): string;
    public function getSupportedInstanceTypes(): array;

    // Instance Management
    public function listInstances(): array;
    public function createInstance(array $config): bool;
    public function startInstance(string $id): bool;
    public function stopInstance(string $id): bool;
    public function restartInstance(string $id): bool;
    public function deleteInstance(string $id): bool;
    public function getInstance(string $id): ?array;

    // Image Management
    public function listImages(): array;
    public function pullImage(string $image): bool;
    public function deleteImage(string $id): bool;

    // Connection Management
    public function connect(array $config): bool;
    public function disconnect(): bool;
    public function isConnected(): bool;

    // Health Check
    public function healthCheck(): array;

    // Password Management
    public function setInstancePassword(string $instanceId, string $password): bool;
    public function resetInstancePassword(string $instanceId): string;

    // SSH
    public function executeSshCommand(string $command): string;
}
