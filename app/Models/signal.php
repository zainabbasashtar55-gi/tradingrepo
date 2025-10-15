<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class signal extends Model
{
   protected $table = 'signals';

    protected $fillable = [
        'image',
        'pair_name',
        'entry_range',
        'take_profit',
        'stop_loss',
        'description',
    ];

}
