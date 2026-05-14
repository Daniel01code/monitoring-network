<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\NetworkLink;
use Illuminate\Database\Seeder;

class NetworkLinkSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer les dispositifs par leur nom
        $router = Device::where('name', 'Routeur Principal')->first();
        $routerBackup = Device::where('name', 'Routeur Backup')->first();
        $fw = Device::where('name', 'Firewall Principal')->first();
        $coreSwitch = Device::where('name', 'Switch Core')->first();
        $distSwitch1 = Device::where('name', 'Switch Distribution 1')->first();
        $distSwitch2 = Device::where('name', 'Switch Distribution 2')->first();
        $webServer = Device::where('name', 'Serveur Web Principal')->first();
        $dbServer = Device::where('name', 'Serveur Base de Données')->first();
        $nas = Device::where('name', 'NAS Principal')->first();
        
        $links = [];
        
        // Firewall -> Routeurs
        if ($fw && $router) {
            $links[] = [
                'source_device_id' => $fw->id,
                'destination_device_id' => $router->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 10000, // 10 Gbps
                'status' => 'up',
            ];
        }
        
        if ($fw && $routerBackup) {
            $links[] = [
                'source_device_id' => $fw->id,
                'destination_device_id' => $routerBackup->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 1000, // 1 Gbps
                'status' => 'up',
            ];
        }
        
        // Routeurs -> Switch Core
        if ($router && $coreSwitch) {
            $links[] = [
                'source_device_id' => $router->id,
                'destination_device_id' => $coreSwitch->id,
                'link_type' => 'fiber',
                'bandwidth_mbps' => 10000,
                'status' => 'up',
            ];
        }
        
        if ($routerBackup && $coreSwitch) {
            $links[] = [
                'source_device_id' => $routerBackup->id,
                'destination_device_id' => $coreSwitch->id,
                'link_type' => 'fiber',
                'bandwidth_mbps' => 1000,
                'status' => 'degraded', // Lien dégradé
            ];
        }
        
        // Switch Core -> Switches Distribution
        if ($coreSwitch && $distSwitch1) {
            $links[] = [
                'source_device_id' => $coreSwitch->id,
                'destination_device_id' => $distSwitch1->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 1000,
                'status' => 'up',
            ];
        }
        
        if ($coreSwitch && $distSwitch2) {
            $links[] = [
                'source_device_id' => $coreSwitch->id,
                'destination_device_id' => $distSwitch2->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 1000,
                'status' => 'up',
            ];
        }
        
        // Switch Core -> Serveurs
        if ($coreSwitch && $webServer) {
            $links[] = [
                'source_device_id' => $coreSwitch->id,
                'destination_device_id' => $webServer->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 1000,
                'status' => 'up',
            ];
        }
        
        if ($coreSwitch && $dbServer) {
            $links[] = [
                'source_device_id' => $coreSwitch->id,
                'destination_device_id' => $dbServer->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 1000,
                'status' => 'up',
            ];
        }
        
        if ($coreSwitch && $nas) {
            $links[] = [
                'source_device_id' => $coreSwitch->id,
                'destination_device_id' => $nas->id,
                'link_type' => 'ethernet',
                'bandwidth_mbps' => 10000, // 10 Gbps pour NAS
                'status' => 'up',
            ];
        }
        
        foreach ($links as $link) {
            NetworkLink::create($link);
        }
    }
}