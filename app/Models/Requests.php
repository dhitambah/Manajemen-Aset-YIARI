<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requests extends Model
{
    protected $table = "tabel_Request";

    protected $fillable = [
        'request_date', 'description', 'status'
    ];
}
