<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackRetailSupply extends Model
{
    protected $table = 'b0016_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
