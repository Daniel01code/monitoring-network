<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'name', 'type', 'ip_address', 'location', 'vendor',
        'firmware_version', 'snmp_community', 'snmp_version',
        'snmp_port', 'status', 'is_critical', 'installation_date',
        'last_maintenance_at', 'notes'
    ];

    protected $casts = [
        'is_critical' => 'boolean',
        'installation_date' => 'date',
        'last_maintenance_at' => 'datetime',
    ];

    // Relations
    public function alerts()
    {
        return $this->belongsToMany(Alert::class, 'alert_device');
    }

    public function metrics()
    {
        return $this->hasMany(DeviceMetric::class);
    }

    public function outgoingLinks()
    {
        return $this->hasMany(NetworkLink::class, 'source_device_id');
    }

    public function incomingLinks()
    {
        return $this->hasMany(NetworkLink::class, 'destination_device_id');
    }

    public function latestMetric()
    {
        return $this->hasOne(DeviceMetric::class)->latest('measured_at');
    }
}