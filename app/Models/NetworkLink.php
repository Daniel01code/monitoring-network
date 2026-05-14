<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetworkLink extends Model
{
    protected $fillable = [
        'source_device_id', 'destination_device_id', 'link_type',
        'bandwidth_mbps', 'status', 'last_status_change_at', 'notes'
    ];

    protected $casts = [
        'last_status_change_at' => 'datetime',
    ];

    public function sourceDevice()
    {
        return $this->belongsTo(Device::class, 'source_device_id');
    }

    public function destinationDevice()
    {
        return $this->belongsTo(Device::class, 'destination_device_id');
    }
}