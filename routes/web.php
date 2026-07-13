<?php

use App\Http\Controllers\DeleteDataController;
use App\Http\Controllers\InsertDataController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Apoteker;
use App\Models\Appointment;
use App\Models\Dokter;
use App\Models\MedicalRecord;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

// Route::get('/dashboard', function () {
//     // Dokter::limit(5)->get();
//     $users = User::all();
//     $dokters = Dokter::with('user')->get();

//     return view('dashboard', compact('users', 'dokters'));
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    $user = auth()->user();
    $dokterBertugas = collect();
    $pasien = collect();
    $myRecords = collect();
    $topObats = collect();

    if ($user->hasRole('admin')) {
        $users = User::with('dokter')->get();
        $dokterBertugas = $users->filter(function ($u) {
            return $u->dokter && $u->dokter->status === 'Bertugas';
        });
    }

    if ($user->hasRole('dokter')) {
        $pasien = Pasien::whereHas('medicalRecord', function ($query) {
            $query->whereNotNull('tgl_berobat');
        })
        ->with('user', 'medicalRecord')
        ->join('medical_records', 'medical_records.pasien_id', '=', 'pasiens.id')
        ->orderByDesc('medical_records.tgl_berobat')
        ->select('pasiens.*')
        ->distinct()
        ->limit(5)
        ->get();
    }

    if ($user->hasRole('pasien')) {
        if ($user->pasien) {
            $myRecords = MedicalRecord::where('pasien_id', $user->pasien->id)
                ->with('dokter.user', 'obats')
                ->orderByDesc('tgl_berobat')
                ->get();
        }
    }

    if ($user->hasRole('apoteker')) {
        $topObats = Obat::select('obats.*')
            ->join('medical_record_obat', 'obats.id', '=', 'medical_record_obat.obat_id')
            ->selectRaw('count(medical_record_obat.obat_id) as total_purchased')
            ->groupBy('obats.id')
            ->orderByDesc('total_purchased')
            ->limit(5)
            ->get();
        
        if ($topObats->isEmpty()) {
            $topObats = Obat::orderByDesc('stok')->limit(5)->get();
        }
    }

    return view('dashboard', compact('dokterBertugas', 'pasien', 'myRecords', 'topObats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get("admin", function(){
    return "<h1>Hello Admin</h1>";
})->middleware(['auth', 'verified', "role:admin"]);

Route::get("dokter", function(){
    return "<h1>Hello dokter</h1>";
})->middleware(['auth', 'verified', "role:admin|dokter"]);

Route::get("apoteker", function(){
    return "<h1>Hello apoteker</h1>";
})->middleware(['auth', 'verified', "role:admin|apoteker"]);

Route::get("pasien", function(){
    return "<h1>Hello pasien</h1>";
})->middleware(['auth', 'verified', "role:admin|pasien"]);

Route::get('user-profile', function () {
    return view("user-profile");
})->middleware(['auth', 'verified', "role:admin|dokter|apoteker|pasien"])->name('user-profile');

Route::get('user-list', function () {
    $users = User::all();
    $dokters = Dokter::with('user')->get();
    $apotekers = Apoteker::with('user')->get();
    $pasiens = Pasien::with('user')->get();

    return view("admin.user-list", compact("users", "dokters", 'apotekers', 'pasiens'));
})->middleware(['auth', 'verified', "role:admin"])->name('user-list');

Route::get('obat-list', function () {
    $obats = Obat::all();
    return view("apoteker.obat-list", compact("obats"));
})->middleware(['auth', 'verified', "role:apoteker"])->name('obat-list');

Route::get('pasien-list', function () {
    $users = User::all();
    $dokters = Dokter::with('user')->get();
    $apotekers = Apoteker::with('user')->get();
    $pasiens = Pasien::with('user')->get();
    $appointments = Appointment::with('pasien')->get();
    $medicalRecords = MedicalRecord::with('dokter')->get();

    return view("dokter.pasien-list", compact("users", "dokters", 'apotekers', 'pasiens', 'appointments', 'medicalRecords'));
})->middleware(['auth', 'verified', "role:dokter"])->name('pasien-list');

Route::get('insert-user', function(){
    return view("admin.insert-user");
})->middleware(['auth', 'verified', "role:admin"]);

Route::get('insert-obat', function(){
    return view("apoteker.insert-obat");
})->middleware(['auth', 'verified', "role:apoteker"]);

Route::get('insert-riwayat', [UserController::class, 'createRiwayat'])->middleware(['auth', 'verified', "role:dokter"])->name('create-riwayat');

Route::get('user-view', function(){
    return view("admin.user-view");
})->middleware(['auth', 'verified', "role:admin"]);

Route::post('tambah-user', [InsertDataController::class, 'storeuser'])->name('tambah-user');

Route::post('tambah-obat', [InsertDataController::class, 'storeobat'])->name('tambah-obat');

Route::get('delete-user/{id}', [DeleteDataController::class, 'deleteuser'])->middleware(['auth', 'verified', "role:admin"])->name('deleteuser');

Route::get('delete-obat/{id}', [DeleteDataController::class, 'deleteobat'])->middleware(['auth', 'verified', "role:apoteker"])->name('deleteobat');

Route::get('delete-riwayat/{id}', [DeleteDataController::class, 'deleteriwayat'])->middleware(['auth', 'verified', "role:dokter"])->name('deleteriwayat');

Route::get('obat-edit', function(){
    return view('apoteker.obat-edit');
});

Route::get('user-edit', function(){
    return view('admin.user-edit');
});

Route::get('/obat-edit/{id}', [ObatController::class, 'showobat'])->name('showobat');
Route::post('/obat-update/{id}', [ObatController::class, 'update'])->name('obat-update');

Route::get('/user-edit/{id}', [UserController::class, 'showuser'])->name('showuser');
Route::post('/user-update/{id}', [UserController::class, 'update'])->name('user-update');

Route::get('atur-pasien/{id}', [UserController::class, 'editPasien'])->name('edit-pasien');
Route::put('atur-pasien/{id}', [UserController::class, 'updatePasien'])->name('update-pasien');

Route::get('insert-riwayat/{id}', [UserController::class, 'editRiwayat'])->middleware(['auth', 'verified', 'role:dokter'])->name('edit-riwayat');
Route::put('update-riwayat/{id}', [UserController::class, 'updateRiwayat'])->middleware(['auth', 'verified', 'role:dokter'])->name('update-riwayat');

Route::get('tambah-riwayat/', [UserController::class, 'createRiwayat'])->middleware(['auth', 'verified', 'role:dokter'])->name('tambah-riwayat');
Route::post('tambah-riwayat/', [UserController::class, 'insertRiwayat'])->middleware(['auth', 'verified', 'role:dokter'])->name('insert-riwayat');

Route::get('edit-riwayat/{id}', [UserController::class, 'editRiwayatCompleted'])->middleware(['auth', 'verified', 'role:dokter'])->name('edit-riwayat-completed');
Route::put('update-riwayat-completed/{id}', [UserController::class, 'updateRiwayatCompleted'])->middleware(['auth', 'verified', 'role:dokter'])->name('update-riwayat-completed');

Route::get('riwayat-saya', [UserController::class, 'riwayatSaya'])->middleware(['auth', 'verified', 'role:pasien'])->name('riwayat-saya');
// method get harus pakai middleware dan sesuai role
require __DIR__.'/auth.php';
