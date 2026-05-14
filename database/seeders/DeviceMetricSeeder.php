<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceMetric;
use Illuminate\Database\Seeder;

class DeviceMetricSeeder extends Seeder
{
    public function run(): void
    {
        $devices = Device::all();
        
        foreach ($devices as $device) {
            // Créer 30 mesures sur 30 jours pour chaque équipement
            for ($i = 0; $i < 30; $i++) {
                // Variation réaliste selon le type d'équipement
                switch ($device->type) {
                    case 'router':
                        $cpuBase = 45;
                        $memBase = 60;
                        $latencyBase = 10;
                        break;
                    case 'switch':
                        $cpuBase = 15;
                        $memBase = 40;
                        $latencyBase = 5;
                        break;
                    case 'server':
                        $cpuBase = 50;
                        $memBase = 70;
                        $latencyBase = 2;
                        break;
                    case 'firewall':
                        $cpuBase = 35;
                        $memBase = 55;
                        $latencyBase = 8;
                        break;
                    case 'access_point':
                        $cpuBase = 25;
                        $memBase = 45;
                        $latencyBase = 15;
                        break;
                    default:
                        $cpuBase = 30;
                        $memBase = 50;
                        $latencyBase = 10;
                }
                
                // Si l'équipement est en warning ou offline, dégrader les métriques
                if ($device->status == 'warning') {
                    $cpuBase += 30;
                    $latencyBase += 50;
                } elseif ($device->status == 'offline') {
                    $cpuBase = 0;
                    $memBase = 0;
                    $latencyBase = 999;
                }
                
                DeviceMetric::create([
                    'device_id' => $device->id,
                    'measured_at' => now()->subDays(29 - $i)->addHours(rand(0, 23)),
                    'cpu_percent' => max(0, min(100, $cpuBase + rand(-15, 25))),
                    'memory_percent' => max(0, min(100, $memBase + rand(-10, 20))),
                    'disk_percent' => $device->type == 'server' ? rand(30, 85) : null,
                    'latency_ms' => max(0, $latencyBase + rand(-5, 45)),
                    'traffic_in_mbps' => $device->type == 'router' ? rand(50, 800) : rand(10, 200),
                    'traffic_out_mbps' => $device->type == 'router' ? rand(40, 700) : rand(5, 180),
                    'packet_loss_percent' => $device->status == 'warning' ? rand(1, 8) : rand(0, 2),
                    'uptime_seconds' => rand(86400, 2592000), // 1 à 30 jours
                    'temperature_celsius' => $device->type == 'server' ? rand(35, 65) : rand(25, 45),
                    'active_sessions' => $device->type == 'router' ? rand(100, 500) : rand(0, 50),
                ]);
            }
        }
    }
}