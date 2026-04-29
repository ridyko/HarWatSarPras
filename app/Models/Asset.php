<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'location', 'status', 
        'purchase_date', 'warranty_expiry', 'description'
    ];

    public function maintenanceLogs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }
}
