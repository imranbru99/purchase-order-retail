<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRetailDiary extends Model
{
    protected $table = 'b0021_diary';

    protected $fillable = ['entry_title', 'happened_on', 'attachment_ref', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
