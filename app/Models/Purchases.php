<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchases extends Model
{
    protected $table = "tabel_Purchases";

    protected $fillable = [
        'invoice_number', 'vendor_id', 'purchase_date', 'total_price'
    ];
}
