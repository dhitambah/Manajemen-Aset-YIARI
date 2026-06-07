<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assets extends Model
{
    protected $table = "tabel_Asset";

    protected $fillable = [
        'asset_id', 'category_id', 'location_id', 'vendor_id', 'asset_name', 'merk', 'tipe', 'serial_number', 'tahun_pemebelian', 'harga', 'kondisi', 'status', 'photo', 'qr_code'
    ];
}
