<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    public function login(Request $request)
{
    // Validate the request
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|exists:users,email',
        'password' => 'required|string|min:5'
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    // Use auth attempt to verify email and password
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    // 7days expiration (sample only)
    $token = $request->user()->createToken('auth-token', ['*'], now()->addDays(7))->plainTextToken;

    return response()->json([
        'token' => $token,
        'role' => auth()->user()->role,
        'message' => 'Successfully logged in',
    ]);
}
public function register(Request $request)
{

    if ($request->has('role') && auth()->user()->role !== 'NURSE') {
        return response()->json(['error' => 'Only nurses can assign roles'], 403);
    }

    $validator = Validator::make($request->all(), [
        'firstname' => 'required|string|max:255',
        'middlename' => 'nullable|string|max:255',
        'lastname' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email',
        'birthdate' => 'required|date',
        'password' => 'required|string|min:6|confirmed',
        'role' => auth()->user()->role === 'NURSE' ? 'required|in:BHW,NURSE' : 'prohibited',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $user = User::create([
        'firstname' => $request->firstname,
        'middlename' => $request->middlename,
        'lastname' => $request->lastname,
        'email' => $request->email,
        'birthdate' => $request->birthdate,
        'password' => Hash::make($request->password),
        'role' => $request->role, // Assign role from request
    ]);

    $token = auth()->login($user);

    return response()->json([
        'user' => $user,
        'token' => $token,
        'role' => $user->role // Include role in response
    ], 201);
}

    // app/Http/Controllers/AuthController.php
public function registerBHW(Request $request)
{
    $validator = Validator::make($request->all(), [
        'firstname' => 'required|string|max:255',
        'lastname' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'birthdate' => 'required|date',
        'password' => 'required|min:6|confirmed'
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $bhw = User::create([
        'firstname' => $request->firstname,
        'lastname' => $request->lastname,
        'email' => $request->email,
        'birthdate' => $request->birthdate,
        'password' => Hash::make($request->password),
        'role' => 'BHW', // Force BHW role
        'created_by' => auth()->id() // Track creator
    ]);

    return response()->json([
        'message' => 'BHW account created successfully',
        'user' => $bhw
    ], 201);
}

    // logout

    public function logout(Request $request)
{
    // Revoke the current user's Sanctum token
    $request->user()->currentAccessToken()->delete();

    return response()->json(['message' => 'Successfully logged out']);
}
    
    protected function createNewToken($token)
{
    $user = auth()->user();

    if ($user === null) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    return response()->json([
        'user' => $user,
        'token' => $token, // Include the token in the JSON response
        'token_type' => 'bearer',
        'expires_in' => now()->addHours(2)->diffInSeconds(now()), // Token expiration time in seconds
    ])
    ->cookie('token', $token, auth()->factory()->getTTL() * 120, null, null, true, true); // Optional: Set the token as a cookie
}
}