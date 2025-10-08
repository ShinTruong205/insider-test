<?php
namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\LeagueService;
use Database\Seeders\DatabaseSeeder;

class LeagueServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_play_week_records_scores_for_next_unplayed_week(): void
    {
        $service = $this->app->make(LeagueService::class);

        // Initially no scores in session
        $this->assertEquals([], session('scores', []));

        // Play first unplayed week
        $service->playWeek();

        $scores = session('scores', []);
        $this->assertNotEmpty($scores);

        // Play next week and ensure more scores are added (monotonic increase)
        $countAfterFirst = count($scores);
        $service->playWeek();
        $scores2 = session('scores', []);
        $this->assertGreaterThan($countAfterFirst, count($scores2));
    }

    public function test_predictions_hidden_until_min_played_threshold(): void
    {
        config()->set('league.predictions_min_played', 4);
        $service = $this->app->make(LeagueService::class);

        // Play fewer than threshold
        $service->playWeek();
        $service->playWeek();
        $data = $service->getData();
        $this->assertEquals([], $data['predictions']);

        // Reach threshold
        $service->playWeek();
        $service->playWeek();
        $data2 = $service->getData();
        $this->assertNotEmpty($data2['predictions']);
    }
}


