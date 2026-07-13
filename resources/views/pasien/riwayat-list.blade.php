@extends('layouts.main')

@section('content')
<div class="content mx-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h1 class="judul">Riwayat Medis Saya</h1>
                </div>
                <div class="card-body table-responsive p-0" style="height: 600px; width:auto; margin: 20px" >
                    <table class="table table-head-fixed table-bordered text-nowrap mt-2 mb-4" style="width: 100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Berobat</th>
                                <th>Nama Dokter</th>
                                <th>Tindakan / Pemeriksaan</th>
                                <th>Daftar Obat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @forelse($records as $row)
                            <tr>
                                <td>{{$no++}}</td>
                                <td>{{$row->tgl_berobat}}</td>
                                <td>{{$row->dokter->user->name ?? 'Dokter'}}</td>
                                <td>{{$row->tindakan}}</td>
                                <td>
                                    @if ($row->obats->isNotEmpty())
                                        <ul class="pl-3 mb-0">
                                            @foreach ($row->obats as $obat)
                                                <li>{{ $obat->name }} ({{ ucfirst($obat->tipe) }})</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada riwayat berobat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
