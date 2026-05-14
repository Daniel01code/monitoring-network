<?php

namespace Database\Seeders;

use App\Models\Device;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $devices = [
            // Routeurs
            [
                'name' => 'Routeur Principal',
                'type' => 'router',
                'ip_address' => '192.168.1.1',
                'location' => 'Salle Serveur - Bâtiment A',
                'vendor' => 'Cisco ASR-1001',
                'firmware_version' => '16.12.4',
                'snmp_community' => 'public_rw',
                'snmp_version' => '2c',
                'status' => 'online',
                'is_critical' => true,
            ],
            [
                'name' => 'Routeur Backup',
                'type' => 'router',
                'ip_address' => '192.168.1.2',
                'location' => 'Salle Serveur - Bâtiment A',
                'vendor' => 'Mikrotik CCR2004',
                'firmware_version' => '7.12',
                'snmp_community' => 'public',
                'status' => 'online',
                'is_critical' => true,
            ],
            
            // Switches
            [
                'name' => 'Switch Core',
                'type' => 'switch',
                'ip_address' => '192.168.1.10',
                'location' => 'Salle Serveur - Bâtiment A',
                'vendor' => 'Cisco Catalyst 9300',
                'firmware_version' => '17.9.1',
                'snmp_community' => 'private',
                'status' => 'online',
                'is_critical' => true,
            ],
            [
                'name' => 'Switch Distribution 1',
                'type' => 'switch',
                'ip_address' => '192.168.1.11',
                'location' => 'Étage 2 - Bâtiment A',
                'vendor' => 'HP Aruba 2930F',
                'firmware_version' => '16.11',
                'snmp_community' => 'public',
                'status' => 'online',
                'is_critical' => false,
            ],
            [
                'name' => 'Switch Distribution 2',
                'type' => 'switch',
                'ip_address' => '192.168.1.12',
                'location' => 'Étage 1 - Bâtiment B',
                'vendor' => 'Dell Networking N2048',
                'firmware_version' => '6.0.1',
                'snmp_community' => 'public',
                'status' => 'warning',
                'is_critical' => false,
            ],
            
            // Serveurs
            [
                'name' => 'Serveur Web Principal',
                'type' => 'server',
                'ip_address' => '192.168.2.10',
                'location' => 'Datacenter - Baie 1',
                'vendor' => 'Dell PowerEdge R750',
                'firmware_version' => '2.15.0',
                'snmp_community' => 'private',
                'status' => 'online',
                'is_critical' => true,
            ],
            [
                'name' => 'Serveur Base de Données',
                'type' => 'server',
                'ip_address' => '192.168.2.11',
                'location' => 'Datacenter - Baie 1',
                'vendor' => 'HP ProLiant DL380',
                'firmware_version' => '3.10',
                'snmp_community' => 'private',
                'status' => 'online',
                'is_critical' => true,
            ],
            [
                'name' => 'Serveur Backup',
                'type' => 'server',
                'ip_address' => '192.168.2.20',
                'location' => 'Datacenter - Baie 2',
                'vendor' => 'Supermicro',
                'firmware_version' => '2.5.1',
                'snmp_community' => 'public',
                'status' => 'offline',
                'is_critical' => false,
            ],
            
            // Firewall
            [
                'name' => 'Firewall Principal',
                'type' => 'firewall',
                'ip_address' => '192.168.1.254',
                'location' => 'Périmètre réseau',
                'vendor' => 'Fortinet FG-200F',
                'firmware_version' => '7.4.3',
                'snmp_community' => 'private',
                'status' => 'online',
                'is_critical' => true,
            ],
            
            // Points d'accès Wi-Fi
            [
                'name' => 'WiFi Étage 1',
                'type' => 'access_point',
                'ip_address' => '192.168.3.10',
                'location' => 'Étage 1 - Bâtiment A',
                'vendor' => 'Ubiquiti U6-Pro',
                'firmware_version' => '6.6.55',
                'snmp_community' => 'public',
                'status' => 'online',
                'is_critical' => false,
            ],
            [
                'name' => 'WiFi Étage 2',
                'type' => 'access_point',
                'ip_address' => '192.168.3.11',
                'location' => 'Étage 2 - Bâtiment A',
                'vendor' => 'Ubiquiti U6-LR',
                'firmware_version' => '6.6.55',
                'status' => 'warning',
                'is_critical' => false,
            ],
            [
                'name' => 'WiFi Salle Réunion',
                'type' => 'access_point',
                'ip_address' => '192.168.3.20',
                'location' => 'Salle de Réunion - Bâtiment B',
                'vendor' => 'TP-Link EAP660',
                'firmware_version' => '1.2.0',
                'snmp_community' => 'public',
                'status' => 'offline',
                'is_critical' => false,
            ],
            
            // NAS
            [
                'name' => 'NAS Principal',
                'type' => 'storage',
                'ip_address' => '192.168.2.30',
                'location' => 'Datacenter - Baie 3',
                'vendor' => 'Synology RS1221+',
                'firmware_version' => 'DSM 7.2',
                'snmp_community' => 'private',
                'status' => 'online',
                'is_critical' => true,
            ],
        ];

        foreach ($devices as $device) {
            Device::create($device);
        }
    }
}