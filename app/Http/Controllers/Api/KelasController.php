<?php

namespace App\Http\Controllers\Api;

use App\Models\Kelas;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelasController extends Controller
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
        $kelas = Kelas::all();

        $response = [
        'kelas'=>$kelas,
        '_links'=>[
            'self'=>url('/api/kelas'),
            'create'=>url('/api/kelas')
        ]
    ];
    return $this->success($response,200,'Data kelas berhasil diambil');
    }

    public function store(Request $request)
    {
        $kelas = Kelas::create($request->all());
        $response = [
            'kelas'=>$kelas,
            '_links'=>[
                'self'=>url('/api/kelas/'.$kelas->id),
                'update'=>url('/api/kelas/'.$kelas->id),
                'delete'=>url('/api/kelas/'.$kelas->id),
                'collection'=>url('/api/kelas')
            ]
        ];
        return $this->success($response,201,'Data kelas berhasil dibuat');
    }

    public function show(Kelas $kelas)
    {
        $response = [
            'kelas'=>$kelas,
            '_links'=>[
                'self'=>url('/api/kelas/'.$kelas->id),
                'update'=>url('/api/kelas/'.$kelas->id),
                'delete'=>url('/api/kelas/'.$kelas->id),
                'collection'=>url('/api/kelas')
            ]
        ];
        return $this->success($response,200,'Data kelas ditemukan');
    }

    public function update(Request $request, Kelas $kelas)
    {
        $kelas->update($request->all());
        $response = [
            'kelas'=>$kelas,
            '_links'=>[
                'self'=>url('/api/kelas/'.$kelas->id),
                'collection'=>url('/api/kelas')
            ]
        ];
        return $this->success($response,200,'Data kelas berhasil diperbarui');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        $response = [
            '_links'=>[
                'collection'=>url('/api/kelas')
            ]
        ];
        return $this->success($response,200,'Data kelas berhasil dihapus');
    }
}
