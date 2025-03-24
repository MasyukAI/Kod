<?php

namespace Database\Seeders;

use App\Models\Earner;
use App\Models\EarnPlan;
use App\Models\Kod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EarnPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a basic plan
        $plan = EarnPlan::create([
            'name' => 'Basic Earn',
            'description' => '10% commission on sign-ups',
            'commission_type' => 'single',
            'cookie_expiry_days' => 30,
            'commission_structure' => json_encode([
                'type' => 'single',
                'entities' => [
                    'signup' => ['rate' => 10, 'unit' => 'percentage']
                ],
                'default' => ['rate' => 5, 'unit' => 'percentage']
            ]),
            'attribution_model' => 'last_touch',
            'is_active' => true,
        ]);

        // Enroll an existing Kod (assume kod_id 1 exists)
        $kod = Kod::find(1) ?? Kod::create(['kod_name' => 'cheesypeesy', 'user_id' => 1]);
        Earner::create([
            'plan_id' => $plan->id,
            'kod_id' => $kod->id,
            'joined_at' => now(),
        ]);
    }
}
