<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackRetailCrew extends Model
{
    protected $table = 'b0016_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'skill_name', 'crew_note', 'emergency_name'];

    protected $casts = [];
}
