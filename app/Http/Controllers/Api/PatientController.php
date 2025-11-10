<?php

namespace App\Http\Controllers\Api;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index()
    {
        $patients = User::where('role', Role::Patient)->latest()->get();
        return response()->json($patients);
    }

    public function store(Request $request)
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

    public function update(Request $request, User $patient)
    {
        $validatedData = $request->validate([
            'name' => 'string|max:255',
            'father_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'email' => 'string|email|max:255|unique:users,email,'.$patient->id,
            'password' => 'nullable|string|min:8',
        ]);

        if (isset($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        $patient->update($validatedData);

        return response()->json($patient);
    }

    public function destroy($patient)
    {
        $patient = User::where('id', $patient)->first();

        if ($patient) {
            $patient->delete();
            return response()->json(null, 204);
        } else {
            return response()->json(['message' => 'Patient not found'], 404);
        }
    }
}
