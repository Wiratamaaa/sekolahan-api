<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function success($data,$statusCode,$message='success')
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
            'status_code' => $statusCode
        ],$statusCode);
    }

    private function failedResponse($message,$statusCode)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => null,
            'status_code' => $statusCode
        ],$statusCode);
    }

    public function index()
    {
        $users = User::all();

        $response = [
            'users' => $users,
            '_links' => [
                'self' => url('/api/users'),
                'create' => url('/api/users')
            ]
        ];

        return $this->success($response,200,'Data user berhasil diambil');
    }

    public function store(Request $request)
    {
        $user = User::create($request->all());

        $response = [
            'user' => $user,
            '_links' => [
                'self' => url('/api/users/'.$user->id),
                'update' => url('/api/users/'.$user->id),
                'delete' => url('/api/users/'.$user->id),
                'collection' => url('/api/users')
            ]
        ];

        return $this->success($response,201,'User berhasil dibuat');
    }

    public function show(User $user)
    {
        if(!$user){
            return $this->failedResponse('User tidak ditemukan',404);
        }

        $response = [
            'user' => $user,
            '_links' => [
                'self' => url('/api/users/'.$user->id),
                'update' => url('/api/users/'.$user->id),
                'delete' => url('/api/users/'.$user->id),
                'collection' => url('/api/users')
            ]
        ];

        return $this->success($response,200,'Data user ditemukan');
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->all());

        $response = [
            'user' => $user,
            '_links' => [
                'self' => url('/api/users/'.$user->id),
                'collection' => url('/api/users')
            ]
        ];

        return $this->success($response,200,'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();

        $response = [
            '_links' => [
                'collection' => url('/api/users')
            ]
        ];

        return $this->success($response,200,'User berhasil dihapus');
    }
}