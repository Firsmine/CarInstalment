<?php

namespace App\Http\Controllers;

use App\Models\Society;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request){
        $request->validate([
            'id_card_number' => 'required|string',
            'password' =>'required|string'
        ]);
        $society = Society::where('id_card_number', $request->id_card_number)->first();
        if (!$society || $society->password !== $request->password){
            return response()->json([
                'status'=>'Error',
                'message'=>'ID Card Number or Password Incorrect'
            ], 401);
        }
        $token = $society->createToken('auth_token')->plainTextToken;
        $regional = [
            'id' => $society->regional->id,
            'province' => $society->regional->province,
            'district' => $society->regional->district,
        ];
        return response()->json([
            'status'=>'success',
            'message'=>'Login successful',
            'data'=>array_merge($society->toArray(), ['token'=>$token, 'regional'=>$regional])
        ], 200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'Logout success'
        ]);
    }
}
