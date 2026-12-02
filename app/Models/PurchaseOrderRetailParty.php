<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRetailParty extends Model
{
    protected $table = 'b0021_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'tax_amount', 'condition_note'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
