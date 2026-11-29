<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterSumber;
use App\Models\MasterStatusSumber;

class SumberAirController extends Controller
{
    public function index()
    {
        $data = MasterSumber::with('statusSumber')->orderBy('created_at', 'desc')->get();
        $statusList = MasterStatusSumber::all();
        
        return view('admin.sumber_air', compact('data', 'statusList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_sumber' => 'required|string|max:10|unique:tbl_master_sumber,kd_sumber',
            'nm_sumber' => 'required|string|max:50',
            'desc_sumber' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'fk_status_gudang' => 'required',
        ]);

        MasterSumber::create([
            'kd_sumber' => strtoupper($request->kd_sumber),
            'nm_sumber' => $request->nm_sumber,
            'desc_sumber' => $request->desc_sumber,
            'alamat' => $request->alamat,
            'fk_status_gudang' => $request->fk_status_gudang,
        ]);

        return back()->with('success', 'Data Sumber Air berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nm_sumber' => 'required|string|max:50',
            'desc_sumber' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'fk_status_gudang' => 'required',
        ]);

        $sumber = MasterSumber::findOrFail($id);
        $sumber->update([
            'nm_sumber' => $request->nm_sumber,
            'desc_sumber' => $request->desc_sumber,
            'alamat' => $request->alamat,
            'fk_status_gudang' => $request->fk_status_gudang,
        ]);

        return back()->with('success', 'Data Sumber Air berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $sumber = MasterSumber::findOrFail($id);
        $sumber->delete();

        return back()->with('success', 'Data Sumber Air berhasil dinonaktifkan (dihapus)!');
    }
}