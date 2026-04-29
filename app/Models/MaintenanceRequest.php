<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    protected $fillable = [
        'asset_id', 'requester_name', 'department', 
        'issue_description', 'priority', 'status'
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
