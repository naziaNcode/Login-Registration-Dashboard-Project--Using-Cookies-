<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomAuth
{
    public function handle(Request $request, Closure $next)
    {
        $sessionId = $request->cookie('session_id');

        if (!$sessionId) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $sessions = json_decode(Storage::get('sessions.json'), true);

        $found = false;

        foreach ($sessions as $session) {
            if ($session['session_id'] === $sessionId) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            return response()->json(['error' => 'Invalid session'], 401);
        }

        return $next($request);
    }
}
