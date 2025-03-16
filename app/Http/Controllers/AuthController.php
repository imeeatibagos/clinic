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

    // Create a new Sanctum token with an expiration time (e.g., 7 days)
    $token = $request->user()->createToken('auth-token', ['*'], now()->addDays(7))->plainTextToken;

    return response()->json([
        'token' => $token,
        'message' => 'Successfully logged in',
    ]);
}
    public function register(Request $request)
    {
        // Validate incoming request
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'birthdate' => 'required|date',
            'password' => 'required|string|min:6|confirmed', // Ensure password confirmation is done
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Create new user
        $user = User::create([
            'firstname' => $request->firstname,
            'middlename' => $request->middlename,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'birthdate' => $request->birthdate,
            'password' => Hash::make($request->password), // Hash the password
        ]);

        // Authenticate the newly created user
        $token = auth()->login($user);

        // Return the newly created user and the token
        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201); // 201 indicates resource created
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
        'expires_in' => now()->addDays(7)->diffInSeconds(now()), // Token expiration time in seconds
    ])
    ->cookie('token', $token, auth()->factory()->getTTL() * 60, null, null, true, true); // Optional: Set the token as a cookie
}
}