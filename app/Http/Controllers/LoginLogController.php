<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $action = $request->query('action');
        $role = $request->query('role');
        $q = trim((string) $request->query('q'));

        $logs = LoginLog::query()
            ->when($action, fn($query) => $query->where('action', $action))
            ->when($role, fn($query) => $query->where('role', $role))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('user_name', 'like', "%{$q}%")
                        ->orWhere('user_identifier', 'like', "%{$q}%")
                        ->orWhere('ip_address', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        return view('admin.logs', compact('logs', 'action', 'role', 'q'));
    }
}