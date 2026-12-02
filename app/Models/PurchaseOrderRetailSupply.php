<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRetailSupply extends Model
{
    protected $table = 'b0021_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'contract_until', 'tax_number', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
