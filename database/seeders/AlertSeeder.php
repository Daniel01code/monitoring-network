<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Device;
use Illuminate\Database\Seeder;

class AlertSeeder extends Seeder
{
    public function run(): void
    {
        $devices = Device::all();
        $users = [
            'admin' => \App\Models\User::where('email', 'admin@monitoring.com')->first(),
            'operator' => \App\Models\User::where('email', 'operator@monitoring.com')->first(),
        ];
        
        $alerts = [
            // Alertes actives critiques
            [
                'title' => 'Perte de connectivité',
                'description' => 'Le Switch Distribution 2 ne répond plus aux requêtes ICMP',
                'severity' => 'critical',
                'type' => 'ping',
                'status' => 'active',
                'device_name' => 'Switch Distribution 2',
            ],
            [
                'title' => 'CPU à 98% sur 5 minutes',
                'description' => 'Charge CPU anormalement élevée sur le serveur web',
                'severity' => 'critical',
                'type' => 'snmp',
                'status' => 'active',
                'device_name' => 'Serveur Web Principal',
            ],
            
            // Alertes actives warning
            [
                'title' => 'Latence élevée',
                'description' => 'Latence vers le Firewall Principal > 100ms',
                'severity' => 'warning',
                'type' => 'latency',
                'status' => 'active',
                'device_name' => 'Firewall Principal',
            ],
            [
                'title' => 'Température excessive',
                'description' => 'Température du NAS à 68°C (seuil: 60°C)',
                'severity' => 'warning',
                'type' => 'snmp',
                'status' => 'active',
                'device_name' => 'NAS Principal',
            ],
            [
                'title' => 'Lien dégradé',
                'description' => 'Perte de paquets sur le lien Routeur Backup -> Switch Core',
                'severity' => 'warning',
                'type' => 'latency',
                'status' => 'active',
                'device_name' => 'Routeur Backup',
            ],
            
            // Alertes acquittées
            [
                'title' => 'Nouvelle version firmware disponible',
                'description' => 'Mise à jour critique disponible pour le Switch Core',
                'severity' => 'info',
                'type' => 'system',
                'status' => 'acknowledged',
                'acknowledged_at' => now()->subHours(2),
                'acknowledged_by' => $users['operator']->id ?? null,
                'device_name' => 'Switch Core',
            ],
            [
                'title' => 'Maintenance planifiée',
                'description' => 'Le serveur de base de données sera en maintenance ce weekend',
                'severity' => 'info',
                'type' => 'manual',
                'status' => 'acknowledged',
                'acknowledged_at' => now()->subDay(),
                'acknowledged_by' => $users['admin']->id ?? null,
                'device_name' => 'Serveur Base de Données',
            ],
            
            // Alertes résolues
            [
                'title' => 'Perte de paquets résolue',
                'description' => 'Le problème de connectivité sur WiFi Salle Réunion a été corrigé',
                'severity' => 'critical',
                'type' => 'ping',
                'status' => 'resolved',
                'resolved_at' => now()->subHours(3),
                'device_name' => 'WiFi Salle Réunion',
            ],
            [
                'title' => 'Mémoire swap saturée',
                'description' => 'Utilisation mémoire critique résolue après redémarrage',
                'severity' => 'warning',
                'type' => 'snmp',
                'status' => 'resolved',
                'resolved_at' => now()->subDay(),
                'device_name' => 'Serveur Backup',
            ],
        ];
        
        foreach ($alerts as $alertData) {
            $deviceName = $alertData['device_name'];
            unset($alertData['device_name']);
            
            $alert = Alert::create($alertData);
            
            // Attacher l'alerte à l'équipement correspondant
            $device = $devices->where('name', $deviceName)->first();
            if ($device) {
                $alert->devices()->attach($device->id);
            }
        }
    }
}