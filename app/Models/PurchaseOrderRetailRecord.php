<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRetailRecord extends Model
{
    protected $table = 'b0021_record';

    protected $fillable = ['po_number', 'vendor_name', 'needed_by', 'line_count', 'owner_name', 'renewal_on'];

    protected $casts = ['needed_by' => 'date', 'renewal_on' => 'date'];
}
