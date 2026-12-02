<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderRetailCrew extends Model
{
    protected $table = 'b0021_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'active_crew', 'crew_note', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
