<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::latest()->get(); // tanpa with('operator')
        return view('admin.assets.index', compact('assets'));
    }

    public function create()
    {
        return view('admin.assets.create'); // tidak perlu kirim $operators
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'asset_code' => 'required|unique:assets',
            'asset_name' => 'required',
            'specs' => 'nullable',
            'purchase_date' => 'required|date',
            // employee_id dihapus
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Asset::create($request->all());

        return redirect()->route('admin.assets.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        return view('admin.assets.edit', compact('asset')); // tanpa $operators
    }

    public function update(Request $request, Asset $asset)
    {
        $validator = Validator::make($request->all(), [
            'asset_code' => 'required|unique:assets,asset_code,' . $asset->asset_id . ',asset_id',
            'asset_name' => 'required',
            'specs' => 'nullable',
            'purchase_date' => 'required|date',
            // employee_id dihapus
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $asset->update($request->all());

        return redirect()->route('admin.assets.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('admin.assets.index')->with('success', 'Data barang berhasil dihapus.');
    }
}