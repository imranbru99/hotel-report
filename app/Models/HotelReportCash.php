<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelReportCash extends Model
{
    protected $table = 'b0567_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'receipt_sent', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
