<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Gestion des utilisateurs et rôles
            PermissionRoleSeeder::class,
            
            // 2. Équipements réseau
            DeviceSeeder::class,
            
            // 3. Liens réseau (topologie)
            NetworkLinkSeeder::class,
            
            // 4. Métriques (historique des performances)
            DeviceMetricSeeder::class,
            
            // 5. Alertes
            AlertSeeder::class,
            
            // 6. Rapports
            ReportSeeder::class,
        ]);
    }
}