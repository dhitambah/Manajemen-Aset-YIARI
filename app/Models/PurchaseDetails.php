<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetails extends Model
{
    protected $table = "tabel_Purchase_Details";

    protected $fillable = [
        'purchase_id', 'asset_name', 'qty', 'price'
    ];
}
