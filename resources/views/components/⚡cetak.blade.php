<?php

use Livewire\Component;
use App\Models\Area;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\Tarif;
use Carbon\Carbon;

new class extends Component
{
    public function semuaData(){
        return Transaksi::where('status', 'keluar')->get();
    }
};
?>

<div>
    <div class="container">
        <div class="row">
            <div class="col-12" wire:loading>
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            @if(session()->has('message'))
            <div class="col-12">
                <div class="alert alert-info" roles="status">
                    {{ session('message') }}
                </div>
            </div>
            @endif
        </div>
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Kelola Transaksi</div>

                <div class="card-body">
                    <h3>Semua Transaksi</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Plat</th>
                                <th>Jenis Kendaraan</th>
                                <th>Area</th>
                                <th>Waktu masuk</th>
                                <th>Waktu keluar</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Biaya</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->semuaData() as $data )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->kendaraan->plat_nomor }}</td>
                                <td>{{ $data->kendaraan->jenis_kendaraan }}</td>
                                <td>{{ $data->area->nama_area }}</td>
                                <td>{{ $data->waktu_masuk }}</td>
                                <td>{{ $data->waktu_keluar }}</td>
                                <td>{{ $data->durasi_jam }} jam</td>
                                <td>{{ $data->status }}</td>
                                <td>Rp. {{ $data->biaya_total }}</td>
                                <td>
                                    <a href="/cetakstruk/{{ $data->id }}" target="_blank" class="btn btn-warning">Cetak Struk</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>  