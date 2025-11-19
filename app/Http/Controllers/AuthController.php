<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // User Registration
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // Load users.json safely
        $users = json_decode(Storage::get('users.json') ?? '[]', true) ?? [];

        // Check if email already exists
        foreach ($users as $u) {
            if ($u['email'] === $request->email) {
                return response()->json(['error' => 'Email already exists'], 400);
            }
        }

        // Add new user
        $users[] = [
            'id'       => count($users) + 1,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password
        ];

        Storage::put('users.json', json_encode($users, JSON_PRETTY_PRINT));

        return response()->json(['message' => 'User registered successfully']);
    }

    // List all users
    public function users()
    {
        $users = json_decode(Storage::get('users.json') ?? '[]', true) ?? [];
        return response()->json($users);
    }

    // User Login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $users = json_decode(Storage::get('users.json') ?? '[]', true) ?? [];

        $user = null;
        foreach ($users as $u) {
            if ($u['email'] === $request->email && $u['password'] === $request->password) {
                $user = $u;
                break;
            }
        }

        if (!$user) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        // Load sessions.json safely
        $sessions = json_decode(Storage::get('sessions.json') ?? '[]', true) ?? [];

        // Create new session
        $sessionId = (string) Str::uuid();
        $sessions[] = [
            'session_id' => $sessionId,
            'user_id'    => $user['id'],
            'created_at' => now()
        ];

        Storage::put('sessions.json', json_encode($sessions, JSON_PRETTY_PRINT));

        // Return cookie
        return response()->json(['message' => 'Login successful'])
                        ->cookie('session_id', $sessionId, 60);
    }
}
