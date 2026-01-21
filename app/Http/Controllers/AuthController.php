<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function register(Request $request, $id = null)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:3',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                $id ? 'unique:users,email,' . $id : 'unique:users,email'
            ],
            'password' => $id ? 'nullable|string|min:6' : 'required|string|min:6',
            // 'role_id' => 'required|exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        if ($id) {
            $user = User::findOrFail($id);

            if ($request->filled('password')) {
                if (Hash::check($request->password, $user->password)) {
                    $passwordToSave = $user->password;
                } else {
                    $passwordToSave = Hash::make($request->password);
                }
            } else {
                $passwordToSave = $user->password;
            }
        } else {
            $passwordToSave = Hash::make($request->password);
        }

        $user = User::updateOrCreate(
            ['id' => $id],
            [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $passwordToSave,
            ]
        );

        $user->syncRoles(Role::find($request->role_id));

        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('roles'),
        ], $id ? 200 : 201);
    }

    // Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->load('roles'),
        ], 200);
    }
}
