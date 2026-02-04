<?php

use Livewire\Component;
use App\Models\Area;

new class extends Component
{
    public $buka = false;

    public $nama_area, $kapasitas, $terisi;
    public $dataEdit;

    public function bukatutup(){
        $this->buka =! $this->buka;
    }
    
    public function simpan(){
        $this->validate([
                'nama_area'=> 'required',
                'kapasitas' => 'required|integer',
                'terisi' => 'required|integer',
            ],[
                'nama_area.required' => 'Nama Area harus diisi!',
                'kapasitas.required' => 'Kapasitas harus diisi!',
                'kapasitas.integer' => 'Kapasitas harus berupa angka',
                'terisi.required' => 'Terisi harus diisi!',
                'terisi.integer' => 'Terisi harus berupa angka'
            ]);
        if($this->dataEdit){
            
            $simpan = $this->dataEdit;
        } else {
            $simpan = new Area();
        }
        $simpan->nama_area = $this->nama_area;
        $simpan->kapasitas = $this->kapasitas;
        $simpan->terisi = $this->terisi;
        $simpan->save();
        $this->reset();
        session()->flash('message', 'Data Berhasil Disimpan');
    }
    public function semuaData(){
        return Area::all();
    }

    public function hapus($data){
        $dihapus = Area::find($data);
        if($dihapus){
            $dihapus->delete();
            session()->flash('message', 'Data Berhasil Dihapus');
        }
    }

    public function edit($data){
        $datayngedit = Area::find($data);
        if($datayngedit){
            $this->dataEdit = $datayngedit;
            $this->nama_area = $this->dataEdit->nama_area;
            $this->kapasitas = $this->dataEdit->kapasitas;
            $this->terisi = $this->dataEdit->kapasitas;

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
            <button class="btn btn-primary btn-sm mb-2" wire:click="bukatutup">+ Tambah Area</button>
            <div class="card">
                <div class="card-header">Kelola Area</div>

                <div class="card-body">
                    <div class="mb-4" wire:show="buka">
                        <form wire:submit="simpan">
                            @error('nama_area')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='nama_area' placeholder="Masukkan nama area" class="form-control mb-2"/>
                            @error('kapasitas')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="number" wire:model='kapasitas' placeholder="Masukkan kapasitas" class="form-control mb-2"/>
                            @error('terisi')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="number" wire:model='terisi' placeholder="Masukkan terisi" class="form-control mb-2"/>
                            <button type="submit" class="btn btn-primary">Simpan Area</button>
                        </form>
                    </div>
                    <hr />
                    <h3>Semua Area</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Area</th>
                                <th>Kapasitas</th>
                                <th>Terisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->semuaData() as $data )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama_area }}</td>
                                <td>{{ $data->kapasitas }}</td>
                                 <td>{{ $data->terisi }}</td>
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