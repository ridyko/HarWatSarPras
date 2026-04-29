<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    protected $fillable = [
        'asset_id', 'technician_name', 'maintenance_date', 
        'type', 'description', 'cost'
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
