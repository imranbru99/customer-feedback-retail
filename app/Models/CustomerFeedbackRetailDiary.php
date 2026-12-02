<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedbackRetailDiary extends Model
{
    protected $table = 'b0016_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'witness_name', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date'];
}
