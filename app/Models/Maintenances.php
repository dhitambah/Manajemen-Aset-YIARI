<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenances extends Model
{
    protected $table = "tabel_Maintenances";

    protected $fillable = [
        'asset_id', 'maintenance_date', 'cost', 'notes', 'status'
    ];
}
