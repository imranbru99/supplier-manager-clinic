<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerClinicSupply extends Model
{
    protected $table = 'b0305_supply';

    protected $fillable = ['sku_code', 'last_cost', 'next_delivery', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
