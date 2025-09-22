<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ap;
use App\Models\Bandwith;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;

class BandwithController extends Controller
{
    function index(Request $req)
    {
        $month = $req->get('month');
        $ap_id = $req->get('ap_id');

        //Ambil data lokasi access point
        $query = Bandwith::with('ap')->latest();

        //Filter bulan
        if ($month) {
            $query->whereMonth('created_at', date('m', strtotime($month)))
                ->whereYear('created_at', date('Y', strtotime($month)));
        }

        //Filter lokasi
        if ($ap_id) {
            $query->where('ap_id', $ap_id);
        }

        $bandwidths = $query->paginate(10)->appends([
            'month' => $month,
            'ap_id' => $ap_id
        ]);

        return view('backend/page/bandwidth/index', [
            'bandwiths' => $bandwidths,
            'month' => $month,
            'ap_id' => $ap_id,
            'aps' => Ap::all()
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
        $req->validate([
            'ap_id' => 'required|exists:aps,id',
            'download' => 'required|numeric',
            'upload' => 'required|numeric',
        ]);

        Bandwith::create([
            'ap_id' => $req->ap_id,
            'download' => $req->download,
            'upload' => $req->upload,
        ]);

        return redirect()->back()->with('success', 'Data bandwidth berhasil disimpan.');
    }

    function export(Request $req)
    {
        $month = $req->get('month');
        $ap_id  = $req->get('ap_id');

        $formattedMonth = null;
        if ($month) {
            $formattedMonth = date('F Y', strtotime($month));
        }

        $query = Bandwith::with('ap');

        //Filter sesuai bulan
        if ($month) {
            $query->whereMonth('created_at', Carbon::parse($month)->month)
                ->whereYear('created_at', Carbon::parse($month)->year);
        }

        //Filter sesuai lokasi access point
        if ($ap_id) {
            $query->where('ap_id', $ap_id);
        }

        $data = $query->get();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Bandwith_" . ($formattedMonth ?? 'Semua Bulan') . ".xls");

        echo "PENGECEKAN WIFI TERMINAL<br>";
        echo "Bulan: " . ($formattedMonth ?? 'Semua Bulan') . " <br><br>";
        echo "<table border='1'>";
        echo "<tr>
            <th>No</th>
            <th>Lokasi AP</th>
            <th>Download</th>
            <th>Upload</th>
            <th>Tanggal Cek</th>
          </tr>";

        $no = 1;
        foreach ($data as $b) {
            echo "<tr>
                <td>{$no}</td>
                <td>{$b->ap->lokasi}</td>
                <td>" . number_format($b->download, 2) . "</td>
                <td>" . number_format($b->upload, 2) . "</td>
                <td>{$b->created_at}</td>
              </tr>";
            $no++;
        }
        echo "</table>";
        exit;
    }
}
