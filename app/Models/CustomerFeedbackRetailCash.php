<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackRetailCash extends Model
{
    protected $table = 'b0016_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'tax_amount', 'method_name', 'chase_on'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
