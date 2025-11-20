<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Workerman\Worker;
use Workerman\Connection\TcpConnection;
use App\Models\Instance;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class StartSshServer extends Command
{
    protected $signature = 'ssh:server {--port=8889}';
    protected $description = 'Start the SSH WebSocket server';

    public function handle()
    {
        $port = $this->option('port');
        $this->info("Starting SSH WebSocket server on port $port...");

        $worker = new Worker("websocket://0.0.0.0:$port");
        $worker->count = 4;

        $worker->onWebSocketConnect = function (TcpConnection $connection, $http_header) {
            // Parse query string
            $queryString = $_SERVER['QUERY_STRING'] ?? '';
            parse_str($queryString, $query);
            
            $token = $query['token'] ?? '';
            // Extract Instance ID from URL path? Workerman doesn't parse path in onWebSocketConnect easily from $_SERVER in all modes, 
            // but we can try to get it from the request URI if available, or pass it as query param.
            // The frontend passes: /api/v1/.../ssh?token=...
            // We need to parse the URI.
            $uri = $_SERVER['REQUEST_URI'] ?? '';
            
            // Validate Token (Simple Sanctum check)
            $accessToken = PersonalAccessToken::findToken($token);
            if (!$accessToken) {
                $connection->close("Unauthorized");
                return;
            }
            
            // Mocking Instance lookup from URI for now. 
            // In reality, we should extract ID from URI regex.
            // URI: /api/v1/user/instances/{id}/ssh
            if (preg_match('/instances\/([^\/]+)\/ssh/', $uri, $matches)) {
                $instanceName = $matches[1];
                $instance = Instance::where('name', $instanceName)->first();
                
                if ($instance) {
                    $this->connectSsh($connection, $instance);
                    return;
                }
            }
            
            $connection->close("Instance not found");
        };

        Worker::runAll();
    }

    protected function connectSsh($connection, $instance)
    {
        // Use system SSH client via proc_open for non-blocking stream handling
        // Note: This requires the container to have 'ssh' client installed (Dockerfile has it)
        // and keys/passwords handled. 
        // For password auth, we might need sshpass.
        
        $cmd = "ssh -tt -o StrictHostKeyChecking=no -o ConnectTimeout=10 ";
        if ($instance->ssh_port) {
            $cmd .= "-p {$instance->ssh_port} ";
        }
        
        // Handle Auth (Simplified: assuming key based or password via sshpass if installed)
        // In production, you'd write the key to a temp file.
        $user = $instance->username ?: 'root';
        $host = $instance->public_ip ?: $instance->private_ip; // Fallback
        
        // For this demo, we just try to connect. 
        // If password is needed, sshpass is required: "sshpass -p 'password' ssh ..."
        if ($instance->password) {
             $cmd = "sshpass -p '{$instance->password}' " . $cmd;
        }
        
        $cmd .= "{$user}@{$host}";

        $descriptors = [
            0 => ['pipe', 'r'], // stdin
            1 => ['pipe', 'w'], // stdout
            2 => ['pipe', 'w'], // stderr
        ];

        $process = proc_open($cmd, $descriptors, $pipes);

        if (is_resource($process)) {
            // Set streams to non-blocking
            stream_set_blocking($pipes[1], 0);
            stream_set_blocking($pipes[2], 0);

            // Forward WS message to SSH stdin
            $connection->onMessage = function ($con, $data) use ($pipes) {
                fwrite($pipes[0], $data);
            };

            // Poll SSH stdout/stderr and forward to WS
            // Workerman Timer to poll streams
            $timer_id = \Workerman\Timer::add(0.01, function () use ($connection, $pipes, $process) {
                if (!is_resource($process)) {
                    $connection->close();
                    return;
                }
                
                // Read stdout
                $out = fread($pipes[1], 8192);
                if ($out) {
                    $connection->send($out);
                }
                
                // Read stderr
                $err = fread($pipes[2], 8192);
                if ($err) {
                    $connection->send($err);
                }
                
                // Check if process is dead
                $status = proc_get_status($process);
                if (!$status['running']) {
                    $connection->close();
                }
            });

            $connection->onClose = function () use ($pipes, $process, $timer_id) {
                \Workerman\Timer::del($timer_id);
                fclose($pipes[0]);
                fclose($pipes[1]);
                fclose($pipes[2]);
                proc_terminate($process);
            };
        } else {
            $connection->send("Failed to start SSH process.");
            $connection->close();
        }
    }
}

