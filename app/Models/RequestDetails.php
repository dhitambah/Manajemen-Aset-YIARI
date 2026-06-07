<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestDetails extends Model
{
    protected $table = "tabel_RequestDetails";

    protected $fillable = [
        'request_id', 'item_name', 'qty', 'notes'
    ];
}
