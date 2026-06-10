<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class order extends Model
{
    use HasFactory;

    protected $fillable = [
        'tgl_order',
        'pelanggan_id',
        'karyawan_id',
        'meja_id',
        'grand_total',
        'status'
    ];

    public function detail() {
        return $this->hasMany(order_detail::class);
    }
    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class);
    }
    public function karyawan() {
        return $this->belongsTo(Karyawan::class);
}
    public function meja() {
        return $this->belongsTo(meja::class);
    }
}
