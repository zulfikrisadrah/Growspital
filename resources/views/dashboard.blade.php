@extends('layouts.main')

@section('content')
<div class="content mx-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-8 mt-1">
                            @if(auth()->user()->hasRole('admin'))
                                <h1 class="judul">Dokter Yang Bertugas</h1>
                            @endif
                            @if(auth()->user()->hasRole('dokter'))
                                <h1 class="judul">Pasien Terbaru</h1>
                            @endif
                            @if(auth()->user()->hasRole('pasien'))
                                <h1 class="judul">Riwayat Pemeriksaan Anda</h1>
                            @endif
                            @if(auth()->user()->hasRole('apoteker'))
                                <h1 class="judul">5 Obat Paling Sering Digunakan</h1>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="dashboard mt-3 ml-4 mb-2 mr-3">
                    @if(auth()->user()->hasRole('admin'))
                    <div class="card-body table-responsive p-0" style="max-height: 600px;" >
                        <table class="table table-head-fixed table-bordered text-nowrap mt-2 mb-4" id="example1" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama</th>
                                    {{-- <th>Peran</th> --}}
                                    <th>Spesialis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach($dokterBertugas as $dokters)
                                <tr>
                                    <td>{{$no++}}</td>
                                    <td>{{$dokters->name}}</td>
                                    {{-- <td>{{$dokters->role}}</td> --}}
                                    <td>{{$dokters->dokter->spesialis}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                    @if(auth()->user()->hasRole('dokter'))
                    <div class="card-body table-responsive p-0">
                    <table class="table table-head-fixed table-bordered text-nowrap mt-2 mb-4" style="width: 100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kategori</th>
                                <th>Tanggal Berobat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @foreach($pasien as $row)
                                <tr>
                                    <td style="vertical-align: middle">{{$no++}}</td>
                                    <td style="vertical-align: middle">{{$row->user->name}}</td>
                                    <td>
                                        @foreach($row->medicalRecord as $record)
                                            {{$record->tgl_berobat}}<br>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                     @endif
                     
                     @if(auth()->user()->hasRole('pasien'))
                     <div class="card-body table-responsive p-0">
                         <table class="table table-head-fixed table-bordered text-nowrap mt-2 mb-4" style="width: 100%">
                             <thead>
                                 <tr>
                                     <th>No.</th>
                                     <th>Tanggal Berobat</th>
                                     <th>Dokter</th>
                                     <th>Tindakan / Pemeriksaan</th>
                                     <th>Obat yang Diberikan</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @php $no = 1; @endphp
                                 @forelse($myRecords as $record)
                                 <tr>
                                     <td>{{ $no++ }}</td>
                                     <td>{{ $record->tgl_berobat }}</td>
                                     <td>{{ $record->dokter->user->name ?? 'Dokter' }}</td>
                                     <td>{{ $record->tindakan }}</td>
                                     <td>
                                         @if($record->obats->isNotEmpty())
                                             <ul class="pl-3 mb-0">
                                                 @foreach($record->obats as $obat)
                                                     <li>{{ $obat->name }} ({{ $obat->tipe }})</li>
                                                 @endforeach
                                             </ul>
                                         @else
                                             -
                                         @endif
                                     </td>
                                 </tr>
                                 @empty
                                 <tr>
                                     <td colspan="5" class="text-center text-muted">Belum ada riwayat pemeriksaan.</td>
                                 </tr>
                                 @endforelse
                             </tbody>
                         </table>
                     </div>
                     @endif

                     @if(auth()->user()->hasRole('apoteker'))
                     <div class="card-body table-responsive p-0">
                         <table class="table table-head-fixed table-bordered text-nowrap mt-2 mb-4" style="width: 100%">
                             <thead>
                                 <tr>
                                     <th>No.</th>
                                     <th>Nama Obat</th>
                                     <th>Deskripsi</th>
                                     <th>Tipe</th>
                                     <th>Stok</th>
                                     <th>Total Penggunaan</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @php $no = 1; @endphp
                                 @forelse($topObats as $obat)
                                 <tr>
                                     <td>{{ $no++ }}</td>
                                     <td>{{ $obat->name }}</td>
                                     <td>{{ $obat->deskripsi }}</td>
                                     <td>
                                         <span class="badge {{ $obat->tipe == 'keras' ? 'badge-danger' : 'badge-primary' }}">
                                             {{ ucfirst($obat->tipe) }}
                                         </span>
                                     </td>
                                     <td>{{ $obat->stok }}</td>
                                     <td>{{ $obat->total_purchased ?? 0 }} kali</td>
                                 </tr>
                                 @empty
                                 <tr>
                                     <td colspan="6" class="text-center text-muted">Belum ada data penggunaan obat.</td>
                                 </tr>
                                 @endforelse
                             </tbody>
                         </table>
                     </div>
                     @endif
                </div>  
            </div>
        </div>
</div>
@endsection