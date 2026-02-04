<?php

use Livewire\Component;
use App\Models\Area;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\Tarif;
use Carbon\Carbon;

new class extends Component
{
    public $buka = false;

    public $kendaraan_id,
    $tarif_id,
    $area_id,
    $status;
    public $dataEdit;

    public function bukatutup(){
        $this->buka =! $this->buka;
    }
    
    public function simpan(){
        $this->validate([
                'kendaraan_id' => 'required',
                'tarif_id' => 'required',
                'area_id' => 'required',
            ],[
                'kendaraan_id.required' => 'Harap memilih kendaraan',
                'tarif_id.required' => 'Harap memilih tarif',
                'area_id.required' => 'Harap memilih area',
            ]);
        
        $tarif = Tarif::find($this->tarif_id);
        $area = Area::find($this->area_id);

        if($this->dataEdit){
            $simpan = $this->dataEdit;
            if($this->dataEdit->area_id != $this->area_id){
                $kurangiterisi = Area::find($this->dataEdit->area_id);
                $kurangiterisi->terisi = $kurangiterisi->terisi-1;
                $kurangiterisi->save();
                $tambahterisi = Area::find($this->area_id);
                $tambahterisi->terisi = $tambahterisi->terisi+1;
                $tambahterisi->save();
            }
            $simpan->area_id = $this->area_id;
            $simpan->tarif_id = $this->tarif_id;
            $simpan->kendaraan_id = $this->kendaraan_id;
            $simpan->save();
        } else {
            $simpan = new Transaksi();
            $simpan->kendaraan_id = $this->kendaraan_id;
            $simpan->tarif_id = $this->tarif_id;
            $simpan->area_id = $this->area_id;
            $simpan->user_id = auth()->id();
            $simpan->waktu_masuk = now();
            $simpan->durasi_jam = 1;
            $simpan->biaya_total = $tarif->tarif_per_jam;
            $simpan->status = 'masuk';
            $simpan->save();
            $area->terisi = $area->terisi +1;
            $area->save();
        }

        $simpan->save();
        $this->reset();
        session()->flash('message', 'Data Berhasil Disimpan');
    }
    public function semuaData(){
        return Transaksi::all();
    }

    public function semuaArea(){
        return Area::all();
    }

    public function semuaTarif(){
        return Tarif::all();
    }

    public function semuaKendaraan(){
        return Kendaraan::all();
    }

    public function keluar($data){
        $transaksikeluar = Transaksi::find($data);
        $waktukeluar = now();
        $waktumasuk = Carbon::parse($transaksikeluar->waktu_masuk);
        $durasi = ceil($waktumasuk->diffInMinutes($waktukeluar) / 60); 
        $biayatota = $durasi * $transaksikeluar->tarif->tarif_per_jam; 
        if($transaksikeluar){
            $transaksikeluar->status = 'keluar';
            $transaksikeluar->waktu_keluar = $waktukeluar;
            $transaksikeluar->durasi_jam = $durasi;
            $transaksikeluar->biaya_total = $biayatota;
            $transaksikeluar->save();
        }
    }

    public function hapus($data){
        $dihapus = Transaksi::find($data);
        $area = Area::find($dihapus->area_id);
        if($dihapus){
            $area->terisi = $area->terisi -1;
            $area->save();
            $dihapus->delete();
            session()->flash('message', 'Data Berhasil Dihapus');
        }
    }

    public function edit($data){
        $datayngedit = Transaksi::find($data);
        if($datayngedit){
            $this->dataEdit = $datayngedit;
            $this->kendaraan_id = $datayngedit->kendaraan_id;
            $this->tarif_id = $datayngedit->tarif_id;
            $this->area_id = $datayngedit->area_id;
            $this->buka = true;
        } else {
            session()->flash('message', 'Terjadi Kesalahan');
        }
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
            <button class="btn btn-primary btn-sm mb-2" wire:click="bukatutup">+ Tambah Transaksi</button>
            <div class="card">
                <div class="card-header">Kelola Transaksi</div>

                <div class="card-body">
                    <div class="mb-4" wire:show="buka">
                        <form wire:submit="simpan">
                            @error('kendaraan_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <select class="form-control mb-2" wire:model="kendaraan_id">
                                <option value="">--Pilih Kendaraan--</option>
                                @foreach ($this->semuaKendaraan() as $data)
                                    <option value="{{ $data->id }}">{{ $data->plat_nomor }} | {{ $data->jenis_kendaraan }} | {{ $data->pemilik }}</option>
                                @endforeach
                            </select>
                            @error('tarif_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <select class="form-control mb-2" wire:model="tarif_id">
                                <option value="">--Pilih Tarif--</option>
                                @foreach ($this->semuaTarif() as $data)
                                    <option value="{{ $data->id }}">{{ $data->jenis_kendaraan }} | {{ $data->tarif_per_jam }}</option>
                                @endforeach
                            </select>
                            @error('area_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <select class="form-control mb-2" wire:model="area_id">
                                <option value="">--Pilih Area--</option>
                                @foreach ($this->semuaArea() as $data)
                                    <option value="{{ $data->id }}">{{ $data->nama_area }} | {{ $data->terisi }} / {{ $data->kapasitas }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                        </form>
                    </div>
                    <hr />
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
                                    @if ($data->status==='masuk')
                                        <button class="btn btn-sm btn-info" wire:click="keluar({{ $data->id }})">Keluar</button>
                                    @endif
                                    <button class="btn btn-sm btn-warning" wire:click="edit({{ $data->id }})">Edit</button>
                                    <button class="btn btn-sm btn-danger" wire:click="hapus({{ $data->id }})" wire:confirm="Yakin?">Hapus</button>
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