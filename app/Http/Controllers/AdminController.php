<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use App\Models\ActivityLog;

class AdminController extends Controller
{
    /**
     * Show the form for creating a new user.
     */
    public function createUser()
    {
        // Simple admin check (can be moved to middleware)
        if (!auth()->user() || !auth()->user()->isAdmin()) { // Assuming isAdmin is implemented or checking email
            abort(403, 'Unauthorized action.');
        }

        return view('admin.users.create');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storeUser(Request $request)
    {
        // Simple admin check
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // Note: We do NOT login the new user, we just redirect back with success
        return redirect()->route('admin.users.create')->with('status', 'User created successfully!');
    }

    /**
     * View system logs.
     */
    public function viewLogs()
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Fetch logs from database with user details
        $logs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.logs', ['logs' => $logs]);
    }
}
