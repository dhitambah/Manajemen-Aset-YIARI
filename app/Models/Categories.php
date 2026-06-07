<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $table = "tabel_Categories";

    protected $fillable = [
        'category_name'
    ];
}
