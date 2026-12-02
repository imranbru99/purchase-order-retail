<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRetailCash extends Model
{
    protected $table = 'b0021_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'method_name', 'chase_on', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
