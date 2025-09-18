<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\MatchSimulator;

class MatchSimulatorTest extends TestCase
{
    public function test_simulate_match_returns_scores()
    {
        $sim = new MatchSimulator();
        $result = $sim->simulateMatch(80, 60);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('home', $result);
        $this->assertArrayHasKey('away', $result);
        $this->assertGreaterThanOrEqual(0, $result['home']);
        $this->assertGreaterThanOrEqual(0, $result['away']);
    }
}
