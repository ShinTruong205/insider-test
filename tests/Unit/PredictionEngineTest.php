<?php
namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\PredictionEngine;

class PredictionEngineTest extends TestCase
{
    public function test_estimate_returns_probabilities()
    {
        $engine = new PredictionEngine();

        $standings = [
            ['team'=>'A','points'=>10],
            ['team'=>'B','points'=>5],
        ];

        $teams = collect([
            (object)['id'=>1,'name'=>'A','strength'=>70],
            (object)['id'=>2,'name'=>'B','strength'=>50],
        ]);

        $result = $engine->estimate($standings, $teams);

        $this->assertArrayHasKey('A', $result);
        $this->assertArrayHasKey('B', $result);
        $this->assertEquals(100, round($result['A'] + $result['B']));
    }
}
