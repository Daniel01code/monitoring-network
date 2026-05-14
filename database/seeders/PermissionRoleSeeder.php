<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionRoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer les permissions (si besoin plus tard)
        $permissions = [
            'view_devices', 'create_devices', 'edit_devices', 'delete_devices',
            'view_alerts', 'acknowledge_alerts',
            'view_reports', 'generate_reports',
            'view_topology', 'edit_topology',
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }
        
        // 2. Créer les rôles avec leurs permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all()); // Admin a tous les droits
        
        $operatorRole = Role::firstOrCreate(['name' => 'operator', 'guard_name' => 'web']);
        $operatorRole->syncPermissions([
            'view_devices', 'view_alerts', 'acknowledge_alerts',
            'view_reports', 'generate_reports', 'view_topology'
        ]);
        
        $viewerRole = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'web']);
        $viewerRole->syncPermissions([
            'view_devices', 'view_alerts', 'view_reports', 'view_topology'
        ]);
        
        // 3. Créer les utilisateurs
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@monitoring.com'],
            [
                'name' => 'Admin',
                'firstname' => 'Super',
                'password' => bcrypt('password'),
                'status' => 'active',
                'last_login_at' => now(),
            ]
        );
        $admin->assignRole('admin');
        
        // Opérateur
        $operator = User::firstOrCreate(
            ['email' => 'operator@monitoring.com'],
            [
                'name' => 'Opérateur',
                'firstname' => 'Jean',
                'password' => bcrypt('password'),
                'status' => 'active',
                'last_login_at' => now(),
            ]
        );
        $operator->assignRole('operator');
        
        // Viewer (Lecteur)
        $viewer = User::firstOrCreate(
            ['email' => 'viewer@monitoring.com'],
            [
                'name' => 'Lecteur',
                'firstname' => 'Paul',
                'password' => bcrypt('password'),
                'status' => 'active',
                'last_login_at' => now(),
            ]
        );
        $viewer->assignRole('viewer');
    }
}