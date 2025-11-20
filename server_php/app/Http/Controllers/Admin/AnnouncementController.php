<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class AnnouncementController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(Announcement::orderBy('priority', 'desc')->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'priority' => 'integer',
            'status' => 'integer',
        ]);

        $announcement = Announcement::create($validated);
        return $this->success($announcement);
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update($request->all());
        return $this->success($announcement);
    }

    public function destroy($id)
    {
        Announcement::destroy($id);
        return $this->success(null, 'Deleted successfully');
    }
}
