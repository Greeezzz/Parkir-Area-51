<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function kendaraan() {
        return $this->belongsTo(Kendaraan::class);
    }
    public function area() {
        return $this->belongsTo(Area::class);
    }
    public function tarif() {
        return $this->belongsTo(Tarif::class);
    }
}
