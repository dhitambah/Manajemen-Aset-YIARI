<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetHolders extends Model
{
    protected $table = "tabel_AssetHolder";

    protected $fillable = [
        'asset_id', 'user_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'
    ];
}
