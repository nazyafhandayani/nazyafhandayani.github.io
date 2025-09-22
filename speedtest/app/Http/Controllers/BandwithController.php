<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ap;
use App\Models\Bandwith;
use Carbon\Carbon;

class BandwithController extends Controller
{
    function index(Request $req)
    {
        // $month = $req->input('month', now()->format('Y-m'));
        // $start = Carbon::parse($month)->startOfMonth();
        // $end = Carbon::parse($month)->endOfMonth();

        // // Ambil data bandwidth per tanggal
        // $data = Bandwith::whereBetween('created_at', [$start, $end])
        //     ->orderBy('created_at')
        //     ->get()
        //     ->groupBy(function ($item) {
        //         return $item->created_at->format('Y-m-d');
        //     });

        // $labels = [];
        // $downloads = [];
        // $uploads = [];

        // foreach ($data as $date => $records) {
        //     $labels[] = $date;
        //     $downloads[] = round($records->avg('download'), 2);
        //     $uploads[] = round($records->avg('upload'), 2);
        // }

        // $bandwidths = $data->paginate(10);

        // return view('backend/page/bandwidth/index', [
        //     'labels' => $labels,
        //     'bandwiths' => $bandwidths,
        //     'downloads' => $downloads,
        //     'uploads' => $uploads,
        //     'month' => $month
        // ]);

        $month = $req->get('month');
        $query = Bandwith::with('ap')->latest();

        if ($month) {
            $query->whereMonth('created_at', date('m', strtotime($month)))
                ->whereYear('created_at', date('Y', strtotime($month)));
        }

        $bandwidths = $query->paginate(10);

        return view('backend/page/bandwidth/index', [
            'bandwiths' => $bandwidths,
            'month' => $month
        ]);
    }

    function check()
    {
        $aps = Ap::all();
        return view('backend/page/bandwidth/cek', [
            'aps' => $aps
        ]);
    }

    function starts(Request $req)
    {
        // $messages = [
        //     'ap_id.required' => 'AP harus dipilih',
        //     'download.required' => 'Download harus diisi',
        //     'download.numeric' => 'Download harus berupa angka (contoh: 10.25)',
        //     'upload.required' => 'Upload harus diisi',
        //     'upload.numeric' => 'Upload harus berupa angka (contoh: 5.75)',
        // ];

        // $validated = $req->validate([
        //     'ap_id' => 'required|exists:aps,id',
        //     'download' => 'required|numeric|between:0,1000', // Batasan nilai
        //     'upload' => 'required|numeric|between:0,1000',
        // ], $messages);

        // try {
        //     $bandwidth = Bandwith::create([
        //         'ap_id' => $validated['ap_id'],
        //         'download' => round($validated['download'], 2),
        //         'upload' => round($validated['upload'], 2),
        //         'tested_at' => now()
        //     ]);

        //     return response()->json([
        //         'status' => 'success',
        //         'message' => 'Data berhasil disimpan',
        //         'data' => $bandwidth
        //     ]);
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'Gagal menyimpan: ' . $e->getMessage()
        //     ], 500);
        // }

        $msg = [
            'ap_id' => 'AP tidak gagal dimuat',
            'download' => 'Download harus berupa angka decimal!',
            'upload' => 'Upload harus berupa angka decimal!'
        ];

        $req->validate(
            [
                'ap_id' => 'required|exists:aps,id',
                'download' => 'required|numeric',
                'upload' => 'required|numeric'
            ],
            $msg
        );

        Bandwith::create([
            'ap_id' => $req->ap_id,
            'download' => $req->download,
            'upload' => $req->upload
        ]);


        return redirect('/bandwidth')->with('success', 'Speedtest berhasil disimpan!');
    }
}
