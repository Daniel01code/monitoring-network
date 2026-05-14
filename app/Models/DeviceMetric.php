<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceMetric extends Model
{
    protected $fillable = [
        'device_id', 'measured_at', 'cpu_percent', 'memory_percent',
        'disk_percent', 'latency_ms', 'traffic_in_mbps', 'traffic_out_mbps',
        'packet_loss_percent', 'uptime_seconds', 'temperature_celsius',
        'active_sessions'
    ];

    protected $casts = [
        'measured_at' => 'datetime',
        'cpu_percent' => 'decimal:2',
        'memory_percent' => 'decimal:2',
        'latency_ms' => 'decimal:2',
        'traffic_in_mbps' => 'decimal:2',
        'traffic_out_mbps' => 'decimal:2',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}