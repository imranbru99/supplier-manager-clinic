<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerClinicRecord extends Model
{
    protected $table = 'b0305_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'owner_name', 'priority_band', 'approved_flag'];

    protected $casts = ['fee_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
