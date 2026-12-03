<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelReportCrew extends Model
{
    protected $table = 'b0567_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hours_week', 'active_crew', 'station_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
