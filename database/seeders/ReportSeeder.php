<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@monitoring.com')->first();
        $operator = User::where('email', 'operator@monitoring.com')->first();
        
        $reports = [
            [
                'title' => 'Rapport Hebdomadaire - Semaine 18',
                'type' => 'weekly',
                'period_start' => now()->subDays(7),
                'period_end' => now(),
                'file_path' => '/reports/weekly_2025_05.pdf',
                'format' => 'pdf',
                'alerts_count' => 12,
                'global_availability' => 99.85,
                'generated_by' => $admin->id ?? 1,
                'created_at' => now()->subDays(1),
            ],
            [
                'title' => 'Rapport Mensuel - Avril 2026',
                'type' => 'monthly',
                'period_start' => now()->subDays(30),
                'period_end' => now(),
                'file_path' => '/reports/monthly_2026_04.pdf',
                'format' => 'pdf',
                'alerts_count' => 45,
                'global_availability' => 99.42,
                'generated_by' => $admin->id ?? 1,
                'created_at' => now()->subDays(2),
            ],
            [
                'title' => 'Analyse des performances Q2',
                'type' => 'custom',
                'period_start' => now()->subMonths(3),
                'period_end' => now(),
                'file_path' => '/reports/q2_performance.csv',
                'format' => 'csv',
                'alerts_count' => 128,
                'global_availability' => 99.21,
                'generated_by' => $operator->id ?? 1,
                'created_at' => now()->subDays(5),
            ],
            [
                'title' => 'Rapport Quotidien - ' . now()->format('Y-m-d'),
                'type' => 'daily',
                'period_start' => now()->subDay(),
                'period_end' => now(),
                'file_path' => '/reports/daily_' . now()->format('Ymd') . '.pdf',
                'format' => 'pdf',
                'alerts_count' => 3,
                'global_availability' => 99.98,
                'generated_by' => $operator->id ?? 1,
                'created_at' => now(),
            ],
        ];
        
        foreach ($reports as $report) {
            Report::create($report);
        }
    }
}