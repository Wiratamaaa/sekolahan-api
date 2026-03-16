<?php

namespace App\Http\Controllers\Api;

use App\Models\Guru;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuruController extends Controller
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
    
    public function index()
    {
        $guru = Guru::all();
        $response = [
            'guru' => $guru,
            '_links' => [
                'self' => url('/api/guru'),
                'create' => url('/api/guru')
            ]
        ];
        return $this->success($response,200,'Data guru berhasil diambil');
    }


    public function store(Request $request)
    {
        $guru = Guru::create($request->all());
        $response = [
            'guru'=>$guru,
            '_links'=>[
                'self'=>url('/api/guru/'.$guru->id),
                'update'=>url('/api/guru/'.$guru->id),
                'delete'=>url('/api/guru/'.$guru->id),
                'collection'=>url('/api/guru')
            ]
        ];
        return $this->success($response,201,'Data guru berhasil dibuat');
    }

    public function show(Guru $guru)
    {
        $response = [
            'guru'=>$guru,
            '_links'=>[
                'self'=>url('/api/guru/'.$guru->id),
                'update'=>url('/api/guru/'.$guru->id),
                'delete'=>url('/api/guru/'.$guru->id),
                'collection'=>url('/api/guru')
            ]
        ];
        return $this->success($response,200,'Data guru ditemukan');
    }

    public function update(Request $request, Guru $guru)
    {
        $guru->update($request->all());
        $response = [
            'guru'=>$guru,
            '_links'=>[
                'self'=>url('/api/guru/'.$guru->id),
                'collection'=>url('/api/guru')
            ]
        ];
        return $this->success($response,200,'Guru berhasil diupdate');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();
        $response = [
            '_links'=>[
                'collection'=>url('/api/guru')
            ]
        ];
        return $this->success($response,200,'Guru berhasil dihapus');
    }
}
