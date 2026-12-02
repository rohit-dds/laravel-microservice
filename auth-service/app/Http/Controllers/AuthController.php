<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        try{
            $data=Validator::make($request->all(),[
                'name'=>'required',
                'email'=>'required|unique:users|email',
                'password'=>'required|min:6'
            ]);

            if($data->fails()){
                return response()->json([
                    'message' => 'Validation failed',
                    'error' => $data->errors(),
                ], 422);
            }
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            return response()->json([
                'message' => 'Registration successful',
                'user' => $user,
            ], 201);
        }catch(Exception $e){
            return response()->json([
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request){
        try{
            $data=Validator::make($request->all(),[
                'email'=>'required',
                'password'=>'required'
            ]);

            if($data->fails()){
                return response()->json([
                    'message' => 'Validation failed',
                    'error' => $data->errors(),
                ], 422);
            }
            $user = User::where('email', $request->email)->first();
            if(!$user){
                return response()->json([
                    'message' => 'User not found',
                ], 404);
            }
            if(!Hash::check($request->password, $user->password)){
                return response()->json([
                    'message' => 'Invalid Credentials',
                ], 422);
            }
            return response()->json([
                'message' => 'Login successful',
                'user' => $user,
                'access_token' => $user->createToken('auth_token')->plainTextToken,
            ], 200);
        }catch(Exception $e){
            return response()->json([
                'message' => 'Login failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function me(Request $request){
        return response()->json([
            'message' => 'User data',
            'user' => $request->user(),
        ], 200);
    }

    public function logout(Request $request){
        try{
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logout successful',
            ], 200);
        }catch(Exception $e){
            return response()->json([
                'message' => 'Logout failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function validateToken($token){
        try{
            $token = JWTAuth::parseToken($token);
            $user = JWTAuth::authenticate($token);
            return response()->json([
                'message' => 'Token is valid',
                'user' => $user,
                'success'=>true
            ], 200);
        }catch(Exception $e){
            return response()->json([
                'message' => 'Token is invalid',
                'error' => $e->getMessage(),
                'success'=>false
            ], 500);
        }
    }
}
