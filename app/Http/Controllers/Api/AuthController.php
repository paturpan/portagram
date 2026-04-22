<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends BaseApiController
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'credential' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data login tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $credential = $request->input('credential');
        $password = $request->input('password');

        $user = User::where('email', $credential)
            ->orWhere('nipp', $credential)
            ->orWhere('handphone', $credential)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Credential tidak ditemukan atau kata sandi salah.',
            ], 401);
        }

        $user->api_token = Str::random(80);
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $user->api_token,
                'user' => $user,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $user = $this->apiUser($request);
        if (! $user) {
            return $this->unauthorizedResponse();
        }

        $user->api_token = null;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Logout berhasil.',
        ]);
    }

    public function me(Request $request)
    {
        $user = $this->apiUser($request);
        if (! $user) {
            return $this->unauthorizedResponse();
        }

        return response()->json([
            'status' => 'success',
            'data' => $user,
        ]);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data registrasi tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        // Optionally, generate token after registration
        $user->api_token = Str::random(80);
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi berhasil.',
            'data' => [
                'token' => $user->api_token,
                'user' => $user,
            ],
        ], 201);
    }
}
