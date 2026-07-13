@section('content')
<x-guest-layout>
    <form method="POST" action="{{ route('update-riwayat-completed', ['id' => $medicalRecord->id]) }}">
        @csrf
        @method('PUT')

        <div class="insert text-center">
            <h1 style="color:black; font-size:30px;">Edit Medical Record</h1>
        </div>
        
        <!-- Pasien Name -->
        <div class="mt-4">
            <x-input-label for="pasien_name" :value="__('Nama Pasien')" />
            <x-text-input id="pasien_name" class="block mt-1 w-full" type="text" :value="$medicalRecord->pasien->user->name ?? ''" required readonly />
        </div>

        <!-- Dokter Name -->
        <div class="mt-4">
            <x-input-label for="dokter_name" :value="__('Nama Dokter')" />
            <x-text-input id="dokter_name" class="block mt-1 w-full" type="text" :value="$medicalRecord->dokter->user->name ?? ''" required readonly />
        </div>

        <!-- Tindakan -->
        <div class="mt-4">
            <x-input-label for="tindakan" :value="__('Tindakan')" />
            <x-text-input id="tindakan" class="block mt-1 w-full" type="text" name="tindakan" :value="$medicalRecord->tindakan" required autofocus autocomplete="tindakan" />
            <x-input-error :messages="$errors->get('tindakan')" class="mt-2" />
        </div>

        <!-- Obat IDs (Multiple) -->
        <div class="mt-4">
            <x-input-label for="obat_ids" :value="__('Obat yang Diberikan')" />
            <select id="obat_ids" name="obat_ids[]" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" multiple required style="height: 120px;">
                @foreach($obats as $obat)
                    <option value="{{ $obat->id }}" {{ in_array($obat->id, $selectedObats) ? 'selected' : '' }}>
                        {{ $obat->name }} (Stok: {{ $obat->stok }}, Tipe: {{ $obat->tipe }})
                    </option>
                @endforeach
            </select>
            <small class="text-gray-500 mt-1 block">Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari 1 obat.</small>
            <x-input-error :messages="$errors->get('obat_ids')" class="mt-2" />
        </div>

        <!-- Tanggal Berobat -->
        <div class="mt-4">
            <x-input-label for="tgl_berobat" :value="__('Tanggal Berobat')" />
            <x-text-input id="tgl_berobat" class="block mt-1 w-full" type="text" name="tgl_berobat" :value="$medicalRecord->tgl_berobat" readonly />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="/pasien-list">
                {{ __('Kembali') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Simpan Perubahan') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
