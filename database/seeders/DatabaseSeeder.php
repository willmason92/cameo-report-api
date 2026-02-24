<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Call;
use App\Models\WorkTask;
use App\Models\ResolutionType;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $resolutionTypes = collect([
            [
                'name' => 'Fix Complete – Parts Collection Required',
                'description' => 'Parts to be collected from Site',
            ],
            [
                'name' => 'Further Diagnosis – Internal – 3rd Party Repair',
                'description' => 'Requires 3rd party internal repair assessment',
            ],
            [
                'name' => 'Awaiting Purchase Order from Customer',
                'description' => 'Awaiting Purchase Order from Customer',
            ],
            [
                'name' => 'Call on Hold at Customer’s Request',
                'description' => 'Customer requested temporary hold',
            ],
        ])->map(fn ($data) => ResolutionType::create($data));

        // Weighted stage distribution
        $stagePool = [
            'Active', 'Active', 'Active',
            'Completed', 'Completed',
            'Draft',
            'Archived'
        ];

        // Generate 300 test records using faker
        for ($i = 0; $i < 300; $i++) {

            // Picks one value from the $stagePool array at random
            $stage = fake()->randomElement($stagePool);

            // Create an associated call with faked data
            $call = Call::create([
                'notes' => fake()->optional()->sentence(),
                'stage' => $stage,
            ]);

            // Generate createdAt date between now & 120 days ago
            $createdAt = Carbon::now()->subDays(rand(0, 120));

            // 80% of tasks have a resolution
            $resolutionId = fake()->boolean(80)
                ? $resolutionTypes->random()->id
                : null;

            WorkTask::create([
                'call_id' => $call->id,
                'resolution_type_id' => $resolutionId,
                'work_started_at' => fake()->optional()->dateTimeBetween($createdAt, '+2 days'),
                'work_completed_at' => fake()->optional()->dateTimeBetween('+1 days', '+10 days'),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
