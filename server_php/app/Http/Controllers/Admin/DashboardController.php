<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Instance;
use App\Models\Provider;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'instances_count' => Instance::count(),
            'providers_count' => Provider::count(),
            'system_load' => sys_getloadavg(),
            'memory_usage' => $this->getMemoryUsage(),
            'disk_usage' => $this->getDiskUsage(),
        ];

        return $this->success($stats);
    }

    private function getMemoryUsage()
    {
        $free = shell_exec('free -m');
        $free = (string)trim($free);
        $free_arr = explode("\n", $free);
        $mem = explode(" ", $free_arr[1]);
        $mem = array_filter($mem);
        $mem = array_merge($mem);
        
        return [
            'total' => $mem[1] ?? 0,
            'used' => $mem[2] ?? 0,
            'free' => $mem[3] ?? 0,
        ];
    }

    private function getDiskUsage()
    {
        $total = disk_total_space('/');
        $free = disk_free_space('/');
        
        return [
            'total' => round($total / 1024 / 1024 / 1024, 2), // GB
            'free' => round($free / 1024 / 1024 / 1024, 2), // GB
            'used' => round(($total - $free) / 1024 / 1024 / 1024, 2), // GB
        ];
    }
}
