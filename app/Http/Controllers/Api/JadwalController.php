<?php

namespace App\Http\Controllers\Api;

use App\Models\Jadwal;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JadwalController extends Controller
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
        $jadwal = Jadwal::all();

        $response = [
            'jadwal'=>$jadwal,
            '_links'=>[
                'self'=>url('/api/jadwal'),
                'create'=>url('/api/jadwal')
            ]
        ];
        return $this->success($response,200,'Data jadwal berhasil diambil');
    }

    public function store(Request $request)
    {
        $jadwal = Jadwal::create($request->all());
        $response = [
            'jadwal'=>$jadwal,
            '_links'=>[
                'self'=>url('/api/jadwal/'.$jadwal->id),
                'update'=>url('/api/jadwal/'.$jadwal->id),
                'delete'=>url('/api/jadwal/'.$jadwal->id),
                'collection'=>url('/api/jadwal')
            ]
        ];
        return $this->success($response,201,'Data jadwal berhasil dibuat');
    }


    public function show(Jadwal $jadwal)
    {
        $response = [
            'jadwal'=>$jadwal,
            '_links'=>[
                'self'=>url('/api/jadwal/'.$jadwal->id),
                'update'=>url('/api/jadwal/'.$jadwal->id),
                'delete'=>url('/api/jadwal/'.$jadwal->id),
                'collection'=>url('/api/jadwal')
            ]
        ];
        return $this->success($response,200,'Data jadwal ditemukan'); 
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($request->all());
        $response = [
            'jadwal'=>$jadwal,
            '_links'=>[
                'self'=>url('/api/jadwal/'.$jadwal->id),
                'collection'=>url('/api/jadwal')
            ]
        ];
        return $this->success($response,200,'Data jadwal berhasil diperbarui');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        $response = [
            '_links'=>[
                'collection'=>url('/api/jadwal')
            ]
        ];
        return $this->success($response,200,'Data jadwal berhasil dihapus');
    }
}
