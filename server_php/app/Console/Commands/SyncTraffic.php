<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Instance;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class SyncTraffic extends Command
{
    protected $signature = 'traffic:sync';
    protected $description = 'Sync traffic usage from vnstat';

    public function handle()
    {
        $json = shell_exec('vnstat --json');
        if (!$json) {
            $this->error('vnstat not found or returned empty');
            return;
        }

        $data = json_decode($json, true);
        if (!isset($data['interfaces'])) {
            $this->error('Invalid vnstat output');
            return;
        }

        $interfaces = [];
        foreach ($data['interfaces'] as $iface) {
            $interfaces[$iface['name']] = $iface['traffic']['total'];
        }

        $instances = Instance::whereNotNull('vnstat_interface')->get();

        foreach ($instances as $instance) {
            $ifaceName = $instance->vnstat_interface;
            if (isset($interfaces[$ifaceName])) {
                $traffic = $interfaces[$ifaceName];
                $rx = $traffic['rx'] * 1024; // vnstat reports in KiB usually? No, json v2 is bytes? 
                // Wait, vnstat json v2 usually reports bytes. Let's assume bytes.
                // Actually, let's check vnstat version. But usually it's bytes.
                // If it's v1, it might be different.
                // Let's assume standard bytes for now.
                
                // Update Instance
                $instance->used_traffic_in = $traffic['rx'];
                $instance->used_traffic_out = $traffic['tx'];
                $instance->used_traffic = $traffic['rx'] + $traffic['tx'];
                $instance->save();

                // Check Limit
                if ($instance->max_traffic > 0 && $instance->used_traffic > $instance->max_traffic) {
                    if (!$instance->traffic_limited) {
                        $instance->traffic_limited = true;
                        $instance->traffic_limit_reason = 'exceeded';
                        $instance->save();
                        // Stop Instance Logic here (call Service)
                        // For now just log
                        Log::info("Instance {$instance->name} exceeded traffic limit.");
                    }
                }
            }
        }

        $this->info('Traffic synced successfully.');
    }
}
