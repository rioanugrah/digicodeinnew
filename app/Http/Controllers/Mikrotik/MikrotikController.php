<?php

namespace App\Http\Controllers\Mikrotik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\MikrotikService;
use Throwable;

class MikrotikController extends Controller
{
    public function index(MikrotikService $mikrotik)
    {
        $connection = $mikrotik->testConnection();
        // dd($connection);
        $active = ['hotspot' => [], 'pppoe' => []];
        if ($connection['connected']) {
            try {
                $active['hotspot'] = $mikrotik->activeHotspotUsers();
                $active['pppoe'] = $mikrotik->activePppUsers();
            } catch (Throwable $e) { report($e); }
        }
        $config = ['host'=>config('mikrotik.host'), 'port'=>config('mikrotik.port'), 'ssl'=>config('mikrotik.ssl')];
        return view('mikrotik.admin.mikrotik.index', compact('connection','active','config'));
    }
}
