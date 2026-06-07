<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendors extends Model
{
    protected $table = "tabel_Vendors";

    protected $fillable = [
        'vendor_name', 'phone', 'address'
    ];
}
