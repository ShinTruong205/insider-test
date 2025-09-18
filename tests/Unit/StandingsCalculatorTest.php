<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\StandingsCalculator;

class StandingsCalculatorTest extends TestCase
{
    public function test_calculate_returns_sorted_standings()
    {
        $calc = new StandingsCalculator();

        $teams = collect([
            (object)['id'=>1,'name'=>'A'],
            (object)['id'=>2,'name'=>'B'],
        ]);

        $matches = collect([
            (object)['id'=>1,'home_team_id'=>1,'away_team_id'=>2],
        ]);

        $scores = [1 => ['home'=>2,'away'=>1]];

        $table = $calc->calculate($teams, $matches, $scores);

        $this->assertEquals('A', $table[0]['team']);
        $this->assertEquals(3, $table[0]['points']);
    }
}
