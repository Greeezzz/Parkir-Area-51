<?php

use Livewire\Component;
use App\Models\Kendaraan;

new class extends Component
{
    public $buka = false;

    public $plat_nomor, $jenis_kendaraan, $warna, $pemilik, $id_user;
    public $dataEdit;

    public function bukatutup(){
        $this->buka =! $this->buka;
    }
    
    public function simpan(){
        $this->validate([
                'plat_nomor'=> 'required',
                'jenis_kendaraan' => 'required',
                'warna' => 'required',
                'pemilik' => 'required',
            ],[
                'plat_nomor.required' => 'Plat nomor harus diisi!',
                'jenis_kendaraan.required' => 'Jenis kendaraan harus diisi!',
                'warna.required' => 'Warna harus diisi!',
                'pemilik.required' => 'Pemilik harus diisi!',
            ]);
        if($this->dataEdit){
            
            $simpan = $this->dataEdit;
        } else {
            $simpan = new Kendaraan();
        }
        $simpan->plat_nomor = $this->plat_nomor;
        $simpan->jenis_kendaraan = $this->jenis_kendaraan;
        $simpan->warna = $this->warna;
        $simpan->pemilik = $this->pemilik;
        $simpan->user_id = auth()->user()->id;
        $simpan->save();
        $this->reset();
        session()->flash('message', 'Data Berhasil Disimpan');
    }
    public function semuaData(){
        return Kendaraan::all();
    }

    public function hapus($data){
        $dihapus = Kendaraan::find($data);
        if($dihapus){
            $dihapus->delete();
            session()->flash('message', 'Data Berhasil Dihapus');
        }
    }

    public function edit($data){
        $datayngedit = Kendaraan::find($data);
        if($datayngedit){
            $this->dataEdit = $datayngedit;
            $this->plat_nomor = $this->dataEdit->plat_nomor;
            $this->jenis_kendaraan = $this->dataEdit->jenis_kendaraan;
            $this->warna = $this->dataEdit->warna;
            $this->pemilik = $this->dataEdit->pemilik;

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
            <button class="btn btn-primary btn-sm mb-2" wire:click="bukatutup">+ Tambah Kendaraan</button>
            <div class="card">
                <div class="card-header">Kelola Kendaraan</div>

                <div class="card-body">
                    <div class="mb-4" wire:show="buka">
                        <form wire:submit="simpan">
                            @error('plat_nomor')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='plat_nomor' placeholder="Masukkan plat nomor" class="form-control mb-2"/>
                            @error('jenis_kendaraan')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='jenis_kendaraan' placeholder="Masukkan Jenis Kendaraan" class="form-control mb-2"/>
                            @error('warna')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='warna' placeholder="Masukkan warna" class="form-control mb-2"/>
                            @error('pemilik')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='pemilik' placeholder="Masukkan pemilik" class="form-control mb-2"/>
                            <button type="submit" class="btn btn-primary">Simpan Kendaraan</button>
                        </form>
                    </div>
                    <hr />
                    <h3>Semua Area</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Plat</th>
                                <th>Jenis Kendaraan</th>
                                <th>Warna</th>
                                <th>Pemilik</th>
                                <th>User</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->semuaData() as $data )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->plat_nomor }}</td>
                                <td>{{ $data->jenis_kendaraan }}</td>
                                <td>{{ $data->warna }}</td>
                                <td>{{ $data->pemilik }}</td>
                                <td>{{ $data->user->name }}</td>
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