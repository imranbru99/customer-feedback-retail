<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackRetailParty extends Model
{
    protected $table = 'b0016_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'priority_band', 'external_ref'];

    protected $casts = ['lifetime_spend' => 'decimal:2'];
}
