<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerClinicCrew extends Model
{
    protected $table = 'b0305_crew';

    protected $fillable = ['phone_no', 'hired_on', 'active_crew', 'crew_note', 'emergency_name', 'shift_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
