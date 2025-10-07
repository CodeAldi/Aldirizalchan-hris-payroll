@extends('layouts.main')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title">Gaji</h5>
        <div class="text-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jabatan</th>
                        <th>Target Penjualan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan Transportasi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($gaji as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->jabatan }}</td>
                        <td>{{ $item->target_penjualan }}</td>
                        <td>{{ $item->gaji_pokok }}</td>
                        <td>{{ $item->tunjangan_transportasi }}</td>
                    </tr>
                        
                    @empty
                        <tr>
                            <td>kosong</td>
                            <td>kosong</td>
                            <td>kosong</td>
                            <td>kosong</td>
                            <td>kosong</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection