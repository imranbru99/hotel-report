<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelReportParty extends Model
{
    protected $table = 'b0567_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'due_on', 'channel_name', 'money_amount'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2'];
}
