<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bandwith;
use App\Models\Ap;
use Illuminate\Support\Facades\DB;

class DasborController extends Controller
{
    function index(Request $req)
    {
        //Login berhasil menampilkan bulan ini dan lokasi semua
        $month = $req->month ?? now()->format('Y-m');
        $apId  = $req->ap_id;

        $bandwidthPerDay = Bandwith::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('AVG(download) as avg_download'),
            DB::raw('AVG(upload) as avg_upload')
        )
            ->when($month, function ($query) use ($month) {
                $query->whereMonth('created_at', date('m', strtotime($month)))
                    ->whereYear('created_at', date('Y', strtotime($month)));
            })
            ->when($apId, function ($query) use ($apId) {
                $query->where('ap_id', $apId);
            })
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $downloads = [];
        $uploads = [];

        foreach ($bandwidthPerDay as $row) {
            $labels[] = date('d M', strtotime($row->date));
            $downloads[] = round($row->avg_download, 2);
            $uploads[] = round($row->avg_upload, 2);
        }

        $aps = Ap::all();

        return view(
            'backend/page/dasbor',
            [
                'labels' => $labels,
                'downloads' => $downloads,
                'uploads' => $uploads,
                'month' => $month,
                'ap_id' => $apId,
                'aps' => $aps,
            ]
        );
    }
}
