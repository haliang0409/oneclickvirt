<?php

namespace App\Jobs;

use App\Models\Task;
use App\Services\ProviderFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Exception;

class ExecuteTask implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function handle(): void
    {
        $this->task->update(['status' => 'running', 'started_at' => now()]);

        try {
            $provider = $this->task->provider;
            if (!$provider) {
                throw new Exception("Provider not found for task");
            }

            $service = ProviderFactory::create($provider);
            $data = json_decode($this->task->task_data, true) ?? [];

            switch ($this->task->task_type) {
                case 'create':
                    $success = $service->createInstance($data);
                    break;
                case 'start':
                    $success = $service->startInstance($this->task->instance->name); // Assuming name is ID for now
                    break;
                case 'stop':
                    $success = $service->stopInstance($this->task->instance->name);
                    break;
                case 'restart':
                    $success = $service->restartInstance($this->task->instance->name);
                    break;
                case 'delete':
                    $success = $service->deleteInstance($this->task->instance->name);
                    break;
                default:
                    throw new Exception("Unknown task type: {$this->task->task_type}");
            }

            if ($success) {
                $this->task->update(['status' => 'completed', 'completed_at' => now(), 'progress' => 100]);
            } else {
                throw new Exception("Operation failed");
            }

        } catch (Exception $e) {
            $this->task->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now()
            ]);
        }
    }
}
