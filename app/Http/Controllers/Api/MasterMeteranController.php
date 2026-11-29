<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterMeterInduk;
use Illuminate\Http\Request;

class MasterMeteranController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua meteran induk, urut berdasarkan nama
        $meteran = MasterMeterInduk::orderBy('nm_master_meter_induk', 'asc')
            ->get(['id_master_meter_induk', 'nm_master_meter_induk', 'no_meteran', 'fk_master_sumber']);

        return response()->json([
            'status' => 'success',
            'data'   => $meteran,
        ]);
    }
}