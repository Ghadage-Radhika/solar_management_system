<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Installation extends Model
{
    protected $fillable = [
        'customer_id',
        'panel_id',
        'installation_date'
    ];
}
