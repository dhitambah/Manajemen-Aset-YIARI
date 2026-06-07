<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetMutations extends Model
{
    protected $table = "tabel_AssetMutations";

    protected $fillable = [
        'asset_id', 'from_location', 'to_location', 'mutation_date', 'notes'
    ];
}
