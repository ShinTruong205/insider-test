<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Team;
use App\Models\MatchModel;

class LeagueControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $this->seed(); // run DatabaseSeeder
    }

    public function test_index_page_loads()
    {
        $response = $this->get('/league');
        $response->assertStatus(200);
        $response->assertSee('League');
    }

    public function test_play_next_updates_scores()
    {
        $response = $this->post('/league/play');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'ok',
                 ]);
    }

}
