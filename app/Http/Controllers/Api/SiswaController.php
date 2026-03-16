<?php

namespace App\Http\Controllers\Api;

use App\Models\Siswa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiswaController extends Controller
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
        $siswa = Siswa::all();

        $response = [
            'siswa'=>$siswa,
            '_links'=>[
                'self'=>url('/api/siswa'),
                'create'=>url('/api/siswa')
            ]
        ];
        return $this->success($response,200,'Data siswa berhasil diambil');
    }

    public function store(Request $request)
    {
        $siswa = Siswa::create($request->all());
        $response = [
            'siswa'=>$siswa,
            '_links'=>[
                'self'=>url('/api/siswa/'.$siswa->id),
                'update'=>url('/api/siswa/'.$siswa->id),
                'delete'=>url('/api/siswa/'.$siswa->id),
                'collection'=>url('/api/siswa')
            ]
        ];
        return $this->success($response,201,'Data siswa berhasil dibuat');
    }

    public function show(Siswa $siswa)
    {
        $response = [
            'siswa'=>$siswa,
            '_links'=>[
                'self'=>url('/api/siswa/'.$siswa->id),
                'update'=>url('/api/siswa/'.$siswa->id),
                'delete'=>url('/api/siswa/'.$siswa->id),
                'collection'=>url('/api/siswa')
            ]
        ];
        return $this->success($response,200,'Data siswa ditemukan');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($request->all());
        $response = [
            'siswa'=>$siswa,
            '_links'=>[
                'self'=>url('/api/siswa/'.$siswa->id),
                'collection'=>url('/api/siswa')
            ]
        ];
        return $this->success($response,200,'Data siswa berhasil diperbarui');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        $response = [
            '_links'=>[
                'collection'=>url('/api/siswa')
            ]
        ];
        return $this->success($response,200,'Data siswa berhasil dihapus');
    }
}
