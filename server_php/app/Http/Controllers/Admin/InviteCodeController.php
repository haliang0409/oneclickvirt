<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InviteCode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Traits\ApiResponse;

class InviteCodeController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(InviteCode::with('user')->orderBy('created_at', 'desc')->paginate(20));
    }

    public function generate(Request $request)
    {
        $count = $request->input('count', 1);
        $codes = [];
        
        for ($i = 0; $i < $count; $i++) {
            $code = InviteCode::create([
                'code' => Str::random(16),
                'created_by' => auth()->id(),
            ]);
            $codes[] = $code;
        }

        return $this->success($codes);
    }

    public function destroy($id)
    {
        InviteCode::destroy($id);
        return $this->success(null, 'Deleted successfully');
    }
}
