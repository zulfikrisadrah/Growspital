<?php

namespace App\Http\Controllers;

use App\Models\Apoteker;
use App\Models\Appointment;
use App\Models\Dokter;
use App\Models\MedicalRecord;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function userindex()
    {
        $users = User::all();
        return view("admin.user-list", compact("users"));
    }
    public function obatindex()
    {
        $obats = Obat::all();
        $dokters = Dokter::with('user')->get();

        return view("admin.user-view", compact("obats", 'dokters'));
    }
    public function medicalrecordindex()
    {
        $medicalrecords = MedicalRecord::all();
        return view("admin.user-list", compact("medicalrecords"));
    }
    public function showuser($id)
    {
        $user = User::find($id);
        return view("admin.user-edit", compact("user"));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'umur' => 'required|integer|min:0',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:admin,dokter,apoteker,pasien',
        ]);

        $user = User::findOrFail($id);

        $currentRole = $user->getRoleNames()->first();

        $user->update($request->all());

        $requestedRole = $request->input('role');

        if ($user->role == 'pasien' && $user->pasien) {
            $user->pasien->update([
                'keluhan' => $request->input('keluhan'),
                'kategori' => $request->input('kategori'),
            ]);

            Appointment::create(['pasien_id'=>$user->pasien->id]);
        }

        if ($user->role == 'dokter' && $user->dokter) {
            $user->dokter->update([
                'status' => $request->input('status'),
            ]);
        }

        if (!empty($currentRole) && $currentRole !== $requestedRole) {
            $user->removeRole($currentRole);
            $user->assignRole($requestedRole);

            $this->deleteRoleData($currentRole, $user->id);
            $this->insertRoleData($requestedRole, $user->id);
        }
        return redirect()->route('user-list')->with('success', 'User updated successfully.');
    }

    private function deleteRoleData($role, $userId)
    {
        if ($role === 'dokter') {
            Dokter::where('user_id', $userId)->delete();
        } elseif ($role === 'apoteker') {
            Apoteker::where('user_id', $userId)->delete();
        } elseif ($role === 'pasien') {
            Pasien::where('user_id', $userId)->delete();
        }
    }

    private function insertRoleData($role, $userId)
    {
        if ($role === 'dokter') {
            Dokter::create(['user_id' => $userId,]);
        } elseif ($role === 'apoteker') {
            Apoteker::create(['user_id' => $userId,]);
        } elseif ($role === 'pasien') {
            Pasien::create(['user_id' => $userId,]);
        }
    }

    public function editPasien($id)
    {
        $user = User::findOrFail($id);
        $pasien = $user->pasien;
    
        return view('admin.atur-pasien', compact('user', 'pasien'));
    }

    public function updatePasien(Request $request, $id)
    {
        $request->validate([
            'keluhan' => 'required|string|max:255',
            'kategori' => 'required|in:umum,gigi',
        ]);

        $user = User::findOrFail($id);

        if (!$user->pasien) {
            abort(404, 'Pasien tidak ditemukan.');
        }

        $user->pasien->update([
            'keluhan' => $request->input('keluhan'),
            'kategori' => $request->input('kategori'),
        ]);

        Appointment::create([
            'pasien_id' => $user->pasien->id,
            'status' => 'Menunggu'
        ]);

        return redirect()->route('user-list')->with('success', 'Pasien berhasil dijadwalkan untuk pemeriksaan.');
    }

    public function createRiwayat()
    {
        $pasiens = Pasien::with('user')->get();
        $obats = Obat::all();
        return view('dokter.insert-riwayat', compact('pasiens', 'obats'));
    }

    public function editRiwayat($id)
    {
        $user = User::findOrFail($id);
        $obats = Obat::all();

        return view('dokter.periksa-pasien', compact('user', 'obats'));
    }

    public function updateRiwayat(Request $request, $id)
    {    
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'keluhan' => 'required|string|max:255',
            'kategori' => 'required|in:umum,gigi',
            'tindakan' => 'required|string',
            'obat_ids' => 'required|array',
            'obat_ids.*' => 'exists:obats,id',
        ]);

        $user = User::findOrFail($id);
        $pasien = Pasien::findOrFail($request->input('pasien_id'));
        $highestAntrian = Pasien::max('nomor_antrian');

        $antrian = ($highestAntrian !== null) ? $highestAntrian + 1 : 1;

        $pasien->update([
            'keluhan' => $request->input('keluhan'),
            'kategori' => $request->input('kategori'),
            'dokter_id' => auth()->user()->dokter->id,
            'nomor_antrian' => $antrian,
        ]);

        $appointment = Appointment::where('pasien_id', $request->input('pasien_id'))
            ->where('status', 'Menunggu')
            ->first();

        if (!$appointment) {
            $appointment = Appointment::where('pasien_id', $request->input('pasien_id'))->first();
        }

        if ($appointment) {
            $appointment->update([
                'status' => 'Selesai',
                'dokter_id' => auth()->user()->dokter->id,
            ]);

            $medicalRecord = MedicalRecord::create([
                'pasien_id' => $request->input('pasien_id'),
                'dokter_id' => auth()->user()->dokter->id,
                'appointment_id' => $appointment->id,
                'tgl_berobat' => now(), 
                'tindakan' => $request->input('tindakan'),
            ]);

            $medicalRecord->obats()->sync($request->input('obat_ids'));
        }

        return redirect()->route('pasien-list')->with('success', 'Pemeriksaan selesai dan rekam medis berhasil dibuat.');
    }

    public function insertRiwayat(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'keluhan' => 'required|string|max:255',
            'kategori' => 'required|in:umum,gigi',
            'tindakan' => 'required|string',
            'obat_ids' => 'required|array',
            'obat_ids.*' => 'exists:obats,id',
        ]);

        $pasien = Pasien::findOrFail($request->input('pasien_id'));
        $highestAntrian = Pasien::max('nomor_antrian');

        $antrian = ($highestAntrian !== null) ? $highestAntrian + 1 : 1;

        $pasien->update([
            'keluhan' => $request->input('keluhan'),
            'kategori' => $request->input('kategori'),
            'dokter_id' => auth()->user()->dokter->id,
            'nomor_antrian' => $antrian,
        ]);

        $appointment = Appointment::create([
            'pasien_id' => $request->input('pasien_id'),
            'dokter_id' => auth()->user()->dokter->id,
            'status' => 'Selesai'
        ]);

        $medicalRecord = MedicalRecord::create([
            'pasien_id' => $request->input('pasien_id'),
            'dokter_id' => auth()->user()->dokter->id,
            'appointment_id' => $appointment->id, 
            'tgl_berobat' => now(), 
            'tindakan' => $request->input('tindakan'),
        ]);

        $medicalRecord->obats()->sync($request->input('obat_ids'));

        return redirect()->route('pasien-list')->with('success', 'Rekam medis berhasil dibuat.');
    }

    public function editRiwayatCompleted($id)
    {
        $medicalRecord = MedicalRecord::findOrFail($id);

        if ($medicalRecord->dokter_id !== auth()->user()->dokter->id) {
            abort(403, 'Anda tidak diperbolehkan mengedit rekam medis buatan dokter lain.');
        }

        $obats = Obat::all();
        $selectedObats = $medicalRecord->obats->pluck('id')->toArray();

        return view('dokter.edit-riwayat', compact('medicalRecord', 'obats', 'selectedObats'));
    }

    public function updateRiwayatCompleted(Request $request, $id)
    {
        $request->validate([
            'tindakan' => 'required|string',
            'obat_ids' => 'required|array',
            'obat_ids.*' => 'exists:obats,id',
        ]);

        $medicalRecord = MedicalRecord::findOrFail($id);

        if ($medicalRecord->dokter_id !== auth()->user()->dokter->id) {
            abort(403, 'Anda tidak diperbolehkan mengubah rekam medis buatan dokter lain.');
        }

        $medicalRecord->update([
            'tindakan' => $request->input('tindakan'),
            'tgl_berobat' => $request->input('tgl_berobat', $medicalRecord->tgl_berobat),
        ]);

        $medicalRecord->obats()->sync($request->input('obat_ids'));

        return redirect()->route('pasien-list')->with('success', 'Rekam medis berhasil diperbarui.');
    }

    public function riwayatSaya()
    {
        $pasien = auth()->user()->pasien;
        if (!$pasien) {
            abort(404, 'Data pasien tidak ditemukan.');
        }

        $records = MedicalRecord::where('pasien_id', $pasien->id)
            ->with('dokter.user', 'obats')
            ->orderByDesc('tgl_berobat')
            ->get();

        return view('pasien.riwayat-list', compact('records'));
    }
}
