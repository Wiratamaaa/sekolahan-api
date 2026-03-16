<?php

namespace App\Http\Controllers\Api;

use App\Models\Mapel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MapelController extends Controller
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
        $mapel = Mapel::all();

        $response = [
            'mapel'=>$mapel,
            '_links'=>[
                'self'=>url('/api/mapel'),
                'create'=>url('/api/mapel')
            ]
        ];
        return $this->success($response,200,'Data mapel berhasil diambil');
    }

    public function store(Request $request)
    {
        $mapel = Mapel::create($request->all());
        $response = [
            'mapel'=>$mapel,
            '_links'=>[
                'self'=>url('/api/mapel/'.$mapel->id),
                'update'=>url('/api/mapel/'.$mapel->id),
                'delete'=>url('/api/mapel/'.$mapel->id),
                'collection'=>url('/api/mapel')
            ]
        ];
        return $this->success($response,201,'Data mapel berhasil dibuat');
    }

    public function show(Mapel $mapel)
    {
        $response = [
            'mapel'=>$mapel,
            '_links'=>[
                'self'=>url('/api/mapel/'.$mapel->id),
                'update'=>url('/api/mapel/'.$mapel->id),
                'delete'=>url('/api/mapel/'.$mapel->id),
                'collection'=>url('/api/mapel')
            ]
        ];
        return $this->success($response,200,'Data mapel ditemukan');
    }

    public function update(Request $request, Mapel $mapel)
    {
        $mapel->update($request->all());
        $response = [
            'mapel'=>$mapel,
            '_links'=>[
                'self'=>url('/api/mapel/'.$mapel->id),
                'collection'=>url('/api/mapel')
            ]
        ];
        return $this->success($response,200,'Data mapel berhasil diperbarui');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        $response = [
            '_links'=>[
                'collection'=>url('/api/mapel')
            ]
        ];
        return $this->success($response,200,'Data mapel berhasil dihapus');
    }
}
