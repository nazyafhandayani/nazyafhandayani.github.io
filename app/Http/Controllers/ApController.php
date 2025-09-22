<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ap;
use App\Models\UserAcc;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ApController extends Controller
{
    function index()
    {
        $ap = Ap::latest()->paginate(10);
        return view('backend/page/ap/index', [
            'ap' => $ap
        ]);
    }

    function edit($id)
    {
        $ap = Ap::find($id);

        if (!$ap) {
            return redirect('/ap')
                ->with('msg', 'Data pegawai tidak ditemukan');
        }

        return view('backend/page/ap/edit', [
            'ap' => $ap
        ]);
    }

    function save(Request $req)
    {
        $pesan = [
            'name' => 'Nama AP harus diisi!',
            'lokasi' => 'Lokasi AP harus diisi!'
        ];

        $required = $req->validate(
            [
                'name' => 'required|string',
                'lokasi' => 'required|string'
            ],
            $pesan
        );

        //buat atau masukkan data ke tabel db
        Ap::create($required);

        return redirect('/ap')->with('success', 'Data AP berhasil disimpan!');
    }

    function update(Request $req)
    {
        $id = $req->input('id');

        $pesan = [
            'name' => 'Nama AP harus diisi!',
            'Lokasi' => 'Lokasi AP harus diisi!'
        ];

        $required = $req->validate(
            [
                'name' => 'required|string',
                'lokasi' => 'required|string'
            ],
            $pesan
        );


        $upap = Ap::find($id);
        if (!$upap) {
            return response()->json([
                'error' => 'Data AP tidak ditemukan'
            ], 404);
        }

        //update data
        $upap->update($required);

        
        return redirect('/ap')->with('success', 'Data AP berhasil diperbarui!');
    }

    function delete($id)
    {
        $ap = Ap::find($id);
        if ($ap) {
            $ap->delete();
        }
        return redirect('/ap')->with('success', 'Data AP berhasil dihapus!');
    }
}
