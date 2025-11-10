<?php

namespace App\Http\Controllers\Api;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use function Illuminate\Support\defer;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $fcm_token = $request->get('fcm_token');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('api-token')->plainTextToken;

            defer(function () use ($token, $fcm_token) {
                Auth::user()->update([
                    'fcm_token' => $fcm_token,
                ]);
            });

            // Run the command if it hasn't already executed today
            defer(fn() => $this->runSendReappointmentNotificationCommand());

            return response()->json([
                'status' => 'success',
                'message' => 'Login successful',
                'user' => $user,
                'token' => $token,
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid credentials',
        ], 401);
    }

    /**
     * Executes the `SendReappointmentNotification` command if it hasn't run today.
     */
    protected function runSendReappointmentNotificationCommand()
    {
        // Create a unique cache key for today's date
        $cacheKey = 'send_reappointment_notification_last_run';
        $currentDate = now()->toDateString();

        // Check if the command has NOT been executed today
        if (Cache::get($cacheKey) !== $currentDate) {
            // Execute the command
            Artisan::call('app:send-reappointment-notification');

            // Update the cache with today's date to mark it as executed
            Cache::put($cacheKey, $currentDate, now()->endOfDay());
        }
    }

    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        $existingUser = User::withTrashed()->where('email', $validatedData['email'])->first();

        if ($existingUser) {
            if ($existingUser->trashed()) {
                $existingUser->forceDelete();
            } else {
                return response()->json(['message' => 'Email is already in use by an active user.'], 422);
            }
        }

        $patient = User::create([
            'name' => $validatedData['name'],
            'father_name' => $validatedData['father_name'],
            'phone' => $validatedData['phone'],
            'address' => $validatedData['address'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => Role::Patient,
        ]);

        return response()->json($patient, 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully',
        ], 200);
    }
}
