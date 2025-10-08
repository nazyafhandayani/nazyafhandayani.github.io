<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ap;
use App\Models\Realtime;
use App\Models\Bandwi;

class RealtimeController extends Controller
{
    function index()
    {
        //Ambil data lokasi access point
        // $realtime = Realtime::with('ap')->latest('lastcheck')->paginate(10);
        $realtime = Realtime::with(['ap', 'bandwith'])->paginate(10);

        return view('backend/page/realtime/index', [
            'realtime' => $realtime
        ]);
    }
}
