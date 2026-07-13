<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function showobat($id)
    {
        $obat = Obat::find($id);
        return view("apoteker.obat-edit", compact("obat"));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:obats,name,' . $id,
            'deskripsi' => 'required|string|max:255',
            'tipe' => 'required|in:keras,biasa',
            'stok' => 'required|integer|min:0',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update($request->all());
        return redirect()->route("obat-list")->with('success', 'Obat berhasil diperbarui.');
    }
}

