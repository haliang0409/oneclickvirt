<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemConfig;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class ConfigController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $configs = SystemConfig::all()->pluck('value', 'key');
        return $this->success($configs);
    }

    public function update(Request $request)
    {
        $data = $request->all();
        foreach ($data as $key => $value) {
            SystemConfig::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        return $this->success(null, 'Configuration updated successfully');
    }
}
