<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function registration(Request $request){
        try{
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6'
            ]);
             
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,            
            ]);

            $token = $user->createToken('auth')->plainTextToken;           

            return response()->json([
                'message' => 'Registration success',
                'data' => $token,
                'status' => 200
            ]);
        }catch(ValidationException $e){
            return response()->json([
                'message' => 'Validation Error',
                'data' => $e->errors(),
                'status' => 401
            ]);
        }
    }

    public function login(Request $request){
        try{
            $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
            
            if(!Auth::attempt($request->only('email', 'password'))){
                return response()->json([
                    'message' => 'Credentials not found',
                    'status' => 401
                ]);
            }

            $user = Auth::user();
            $user->tokens()->delete();
            $token = $user->createToken('auth')->plainTextToken;
            return response()->json([
                'message' => 'Login success',
                'data' => $token,
                'status' => 200
            ]);
        }catch(ValidationException $e){
            return response()->json([
                'message' => 'Validation Error',
                'data' => $e->errors(),
                'status' => 401
            ]);
        }
    }
    public function logout(Request $request){        
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Logout success',
            'status' => 200
        ]);
    }
}
