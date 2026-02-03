<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    use HasFactory;

    protected $fillable = ['contract_id', 'service_date', 'hours', 'description', 'status'];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}
