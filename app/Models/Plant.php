<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

    // Allow mass assignment for these columns
    protected $fillable = [
        'plant_name',
        'location',
        'capacity',
        'installation_date',
        'energy_daily',
        'energy_monthly',
        'maintenance_status',
        'description',
        'user_id',
    ];

    // Optional: define relation to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
