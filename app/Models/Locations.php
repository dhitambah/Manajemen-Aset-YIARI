<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locations extends Model
{
    protected $table = "tabel_Locations";

    protected $fillable = [
        'location_name', 'description'
    ];
}
