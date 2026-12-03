<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerClinicDiary extends Model
{
    protected $table = 'b0305_diary';

    protected $fillable = ['location_name', 'attachment_ref', 'cost_impact', 'next_step', 'diary_note', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
