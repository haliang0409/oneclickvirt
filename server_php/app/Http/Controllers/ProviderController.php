<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProviderController extends Controller
{
    public function index()
    {
        return $this->success(Provider::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:providers,name|max:64',
            'type' => 'required|string|in:docker,lxd,incus,proxmox',
            'endpoint' => 'nullable|string',
            'ssh_port' => 'integer|min:1|max:65535',
            'username' => 'nullable|string',
        ]);

        $provider = new Provider($validated);
        $provider->uuid = Str::uuid();
        $provider->save();

        return $this->success($provider, 'Provider created successfully');
    }

    public function show($id)
    {
        $provider = Provider::findOrFail($id);
        return $this->success($provider);
    }

    public function update(Request $request, $id)
    {
        $provider = Provider::findOrFail($id);
        $provider->update($request->all());
        return $this->success($provider);
    }

    public function destroy($id)
    {
        $provider = Provider::findOrFail($id);
        $provider->delete();
        return $this->success(null, 'Provider deleted successfully');
    }
}
