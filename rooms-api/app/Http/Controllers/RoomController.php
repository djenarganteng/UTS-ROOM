<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return Room::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string',
            'lokasi' => 'required|string',
            'kapasitas' => 'required|integer',
            'tipe_ruangan' => 'required|in:kelas,lab,meeting',
            'status' => 'required|in:tersedia,dipakai,perawatan',
        ]);

        $room = Room::create($request->all());
        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $room]);
    }

    public function show($id)
    {
        return Room::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $room->update($request->all());
        return response()->json(['message' => 'Data berhasil diperbarui', 'data' => $room]);
    }

    public function destroy($id)
    {
        Room::destroy($id);
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
