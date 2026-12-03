<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerClinicCash extends Model
{
    protected $table = 'b0305_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'issued_on', 'due_on', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date'];
}
