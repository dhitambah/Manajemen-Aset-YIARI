<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $table = "tabel_Divisi";

    protected $fillable = [
        'nama_divisi', 'operator_id'
    ];
}
