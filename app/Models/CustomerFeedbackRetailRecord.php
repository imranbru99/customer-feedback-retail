<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackRetailRecord extends Model
{
    protected $table = 'b0016_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'balance_due', 'approved_flag'];

    protected $casts = ['balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
