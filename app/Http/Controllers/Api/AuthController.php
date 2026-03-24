<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Tymon\JwtAuth\Facades\JwtAuth;

Class AuthController extends Controller
{
    public function cek_token()
    {
        $user = JWTAuth::parseToken()->authenticate();
        
        return $this->success($user,200);
    }

    public function __construct()
    {
        $this->middleware('jwt.verify', ['except' => ['login']]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            $pesan = $validator->errors();

            return $this->failedResponse($pesan, 422);
        }

        $credentials = request(['email', 'password']);
        if (! $token = auth()->attempt($credentials)) {
            return $this->failedResponse('Email atau password salah!', 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Logged in.',
            'token' => $token
        ]);
    }

    private function success($data,$statusCode,$message='success')
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    private function failedResponse($message,$statusCode)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => null,
            'status_code' => $statusCode
        ], $statusCode);
    }
}
