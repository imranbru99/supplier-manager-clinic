<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerClinicParty extends Model
{
    protected $table = 'b0305_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'priority_band', 'external_ref'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
