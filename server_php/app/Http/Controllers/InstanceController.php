<?php

namespace App\Http\Controllers;

use App\Models\Instance;
use App\Models\Provider;
use App\Models\Task;
use App\Jobs\ExecuteTask;
use App\Services\ProviderFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class InstanceController extends Controller
{
    public function index($providerId)
    {
        $provider = Provider::findOrFail($providerId);
        // Sync instances from provider if needed, or just return DB cache
        // For now, return DB cache
        $instances = Instance::where('provider_id', $providerId)->get();
        return $this->success($instances);
    }

    public function store(Request $request, $providerId)
    {
        $provider = Provider::findOrFail($providerId);
        
        $request->validate([
            'name' => 'required|string|max:64',
            'image' => 'required|string',
            'cpu' => 'integer|min:1',
            'memory' => 'integer|min:128',
        ]);

        // Create Task
        $task = Task::create([
            'uuid' => Str::uuid(),
            'task_type' => 'create',
            'status' => 'pending',
            'user_id' => Auth::id(),
            'provider_id' => $provider->id,
            'task_data' => json_encode($request->all()),
        ]);

        // Dispatch Job
        ExecuteTask::dispatch($task);

        // Return Task or Instance placeholder?
        // For compatibility, if the frontend expects an instance, we might need to create a "pending" instance record first.
        
        $instance = Instance::create([
            'name' => $request->name,
            'provider_id' => $provider->id,
            'provider_name' => $provider->name,
            'user_id' => Auth::id(),
            'status' => 'creating',
            'image' => $request->image,
            'cpu' => $request->cpu ?? 1,
            'memory' => $request->memory ?? 512,
        ]);
        
        $task->instance_id = $instance->id;
        $task->save();

        return $this->success($instance, 'Instance creation started');
    }

    public function show($providerId, $name)
    {
        $instance = Instance::where('provider_id', $providerId)
            ->where('name', $name)
            ->firstOrFail();
        return $this->success($instance);
    }

    public function start(Request $request, $providerId, $name)
    {
        return $this->dispatchAction($providerId, $name, 'start');
    }

    public function stop(Request $request, $providerId, $name)
    {
        return $this->dispatchAction($providerId, $name, 'stop');
    }

    public function destroy($providerId, $name)
    {
        return $this->dispatchAction($providerId, $name, 'delete');
    }

    protected function dispatchAction($providerId, $name, $action)
    {
        $instance = Instance::where('provider_id', $providerId)
            ->where('name', $name)
            ->firstOrFail();

        $task = Task::create([
            'uuid' => Str::uuid(),
            'task_type' => $action,
            'status' => 'pending',
            'user_id' => Auth::id(),
            'provider_id' => $providerId,
            'instance_id' => $instance->id,
        ]);

        ExecuteTask::dispatch($task);

        return $this->success(null, "Instance $action started");
    }
    
    public function images($providerId)
    {
        $provider = Provider::findOrFail($providerId);
        try {
            $service = ProviderFactory::create($provider);
            $images = $service->listImages();
            return $this->success($images);
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }
}
