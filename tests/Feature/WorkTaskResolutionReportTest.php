<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Call;
use App\Models\WorkTask;
use App\Models\ResolutionType;

class WorkTaskResolutionReportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
       public function it_returns_grouped_resolution_types_within_date_range(): void
    {
        // Create tasks in one step using factories and relationships
        WorkTask::factory()
            ->count(2)
            ->forResolutionType(['name' => 'Fix Complete'])
            ->forCall(['stage' => 'Active'])
            ->create(['created_at' => now()->subDays(2)]);

        WorkTask::factory()
            ->forResolutionType(['name' => 'Awaiting PO'])
            ->forCall(['stage' => 'Draft'])
            ->create(['created_at' => now()->subDays(1)]);

        // Hit the endpoint with a date range
        $response = $this->getJson('/api/reports/work-tasks/resolutions?from=' . now()->subWeek()->toDateString() . '&to=' . now()->toDateString());

        // Check status
        $response->assertOk();

        // Assert only the active resolution type appears
        $jsonData = $response->json('resolution_types');
        $this->assertCount(1, $jsonData);
        $this->assertEquals('Fix Complete', $jsonData[0]['name']);
        $this->assertEquals(2, $jsonData[0]['count']);
    }
}
