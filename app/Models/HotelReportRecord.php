<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelReportRecord extends Model
{
    protected $table = 'b0567_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'due_on', 'handler_name', 'tax_amount'];

    protected $casts = ['checked_in' => 'boolean', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
