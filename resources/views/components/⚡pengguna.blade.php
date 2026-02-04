<?php

use Livewire\Component;
use App\Models\User;

new class extends Component
{
    public $buka = false;

    public $name, $email, $password, $peran;
    public $dataEdit;

    public function bukatutup(){
        $this->buka =! $this->buka;
    }

    public function simpan(){
        if($this->dataEdit){
            $this->validate([
                'name'=> 'required',
                'email' => 'required|email|unique:users,email,'.$this->dataEdit->id,
                'peran' => 'required',
            ],[
                'name.required' => 'Nama pengguna harus diisi!',
                'email.required' => 'Email harus diisi!',
                'email.email' => 'Format Email harus benar!',
                'email.unique' => 'Email tersebut sudah terdaftar, mohon ganti',
                'password.required' => 'Password harus diisi!',
                'peran.required' => 'Peran wajib di pilih',
            ]);
            $simpan = $this->dataEdit;
        } else {
            $this->validate([
                'name'=> 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required',
                'peran' => 'required',
            ],[
                'name.required' => 'Nama pengguna harus diisi!',
                'email.required' => 'Email harus diisi!',
                'email.email' => 'Format Email harus benar!',
                'email.unique' => 'Email tersebut sudah terdaftar, mohon ganti',
                'password.required' => 'Password harus diisi!',
                'peran.required' => 'Peran wajib di pilih',
            ]);

            $simpan = new User();
        }
        $simpan->name = $this->name;
        $simpan->email = $this->email;
        if($this->password){
            $simpan->password=bcrypt($this->password);
        };
        $simpan->peran = $this->peran;
        $simpan->save();
        $this->reset();
        session()->flash('message', 'Data Berhasil Disimpan');
    }
    public function semuaData(){
        return User::all();
    }

    public function hapus($data){
        $dihapus = User::find($data);
        if($dihapus){
            $dihapus->delete();
            session()->flash('message', 'Data Berhasil Dihapus');
        }
    }

    public function edit($data){
        $datayngedit = User::find($data);
        if($datayngedit){
            $this->dataEdit = $datayngedit;
            $this->name = $this->dataEdit->name;
            $this->email = $this->dataEdit->email;
            $this->peran = $this->dataEdit->peran;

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
            <button class="btn btn-primary btn-sm mb-2" wire:click="bukatutup">+ Tambah Pengguna</button>
            <div class="card">
                <div class="card-header">Kelola Pengguna</div>

                <div class="card-body">
                    <div class="mb-4" wire:show="buka">
                        <form wire:submit="simpan">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="text" wire:model='name' placeholder="Masukkan nama" class="form-control mb-2"/>
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="email" wire:model='email' placeholder="Masukkan email" class="form-control mb-2"/>
                            @error('password')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input type="password" wire:model='password' placeholder="Masukkan password" class="form-control mb-2"/>
                            @error('peran')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <select class="form-control mb-2" wire:model='peran'>
                                 <option value="" >--Pilih Peran--</option>
                                 <option value="admin" >Admin</option>
                                 <option value="petugas" >Petugas</option>
                                 <option value="owner" >Owner</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                        </form>
                    </div>
                    <hr />
                    <h3>Semua Pengguna</h3>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($this->semuaData() as $data )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->name }}</td>
                                <td>{{ $data->email }}</td>
                                <td>{{ $data->peran }}</td>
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