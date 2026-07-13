<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\User;
use Illuminate\Http\Request;

class DeleteDataController extends Controller
{
    public function deleteuser($id)
    {
        $user = User::find($id);
    
        if (!$user) {
            return redirect()->route('user-list')->with('error', 'User not found.');
        }
    
        $user->delete();
            return redirect()->route('user-list')->with('success', 'User deleted successfully.');
    }

    public function deleteobat($id)
    {
        $obat = Obat::find($id);
    
        if (!$obat) {
            return redirect()->route('obat-list')->with('error', 'Obat not found.');
        }
    
        $obat->delete();
            return redirect()->route('obat-list')->with('success', 'Obat deleted successfully.');
    }

    public function deleteriwayat($id)
    {
        $record = \App\Models\MedicalRecord::findOrFail($id);
    
        if ($record->dokter_id !== auth()->user()->dokter->id) {
            abort(403, 'Anda tidak diperbolehkan menghapus rekam medis buatan dokter lain.');
        }
    
        $record->delete();
        return redirect()->route('pasien-list')->with('success', 'Rekam medis berhasil dihapus.');
    }
    

}
