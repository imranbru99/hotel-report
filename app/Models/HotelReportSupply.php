<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelReportSupply extends Model
{
    protected $table = 'b0567_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'preferred', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
