<?php

use Livewire\Component;
use App\Models\Tarif;

new class extends Component
{
    public $buka = false;

    public $jenis_kendaraan, $tarif_per_jam;
    public $dataEdit;

    public function bukatutup(){
        $this->buka =! $this->buka;
    }
    
    public function simpan(){
        $this->validate([
                'jenis_kendaraan'=> 'required',
                'tarif_per_jam' => 'required|integer',
            ],[
                'jenis_kendaraan.required' => 'Jenis Kendaraan harus diisi!',
                'tarif_per_jam.required' => 'Tarif harus diisi!',
                'tarif_per_jam.integer' => 'Tarif harus berupa angka'
            ]);
        if($this->dataEdit){
            
            $simpan = $this->dataEdit;
        } else {
            $simpan = new Tarif();
        }
        $simpan->jenis_kendaraan = $this->jenis_kendaraan;
        $simpan->tarif_per_jam = $this->tarif_per_jam;
        $simpan->save();
        $this->reset();
        session()->flash('message', 'Data Berhasil Disimpan');
    }
    public function semuaData(){
        return Tarif::all();
    }

    public function hapus($data){
        $dihapus = Tarif::find($data);
        if($dihapus){
            $dihapus->delete();
            session()->flash('message', 'Data Berhasil Dihapus');
        }
    }

    public function edit($data){
        $datayngedit = Tarif::find($data);
        if($datayngedit){
            $this->dataEdit = $datayngedit;
            $this->jenis_kendaraan = $this->dataEdit->jenis_kendaraan;
            $this->tarif_per_jam = $this->dataEdit->tarif_per_jam;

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
            <button class="btn btn-primary btn-sm mb-2" wire:click="bukatutup">+ Tambah Tarif</button>
            <div class="card">
                <div class="card-header">Kelola Tarif</div>

                <div class="card-body">
                    <div class="mb-4" wire:show="buka">
                        <form wire:submit="simpan">
                            @error('jenis_kendaraan')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='jenis_kendaraan' placeholder="Masukkan jenis kendaraan" class="form-control mb-2"/>
                            @error('tarif_per_jam')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="number" wire:model='tarif_per_jam' placeholder="Masukkan Tarif" class="form-control mb-2"/>
                            <button type="submit" class="btn btn-primary">Simpan Tarif</button>
                        </form>
                    </div>
                    <hr />
                    <h3>Semua Tarif</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Kendaraan</th>
                                <th>Tarif</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->semuaData() as $data )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->jenis_kendaraan }}</td>
                                <td>{{ $data->tarif_per_jam }}</td>
                                <td>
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