<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'title', 'description', 'severity', 'type', 'status',
        'acknowledged_at', 'resolved_at', 'notification_sent',
        'acknowledgment_comment', 'acknowledged_by'
    ];

    protected $casts = [
        'notification_sent' => 'boolean',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    // Relations
    public function devices()
    {
        return $this->belongsToMany(Device::class, 'alert_device');
    }

    public function acknowledgedBy()
    {
        return $this->belongsTo(User::class, 'acknowledged_by');
    }
}