<?php
namespace App\Services;

use App\Models\MatchModel;

class MatchSimulator
{
    public function simulateMatch($homeStrength, $awayStrength)
    {
        $total = max(1, $homeStrength + $awayStrength);
        $homeExp = 1.5 * ($homeStrength / $total) * 3.0;
        $awayExp = 1.2 * ($awayStrength / $total) * 2.0;
        $home = max(0, (int) round($homeExp + rand(-1,1)));
        $away = max(0, (int) round($awayExp + rand(-1,1)));
        return ['home'=>$home,'away'=>$away];
    }

    public function playWeek($week, $matches, &$scores, $teamsById)
    {
        foreach ($matches as $m) {
            if ($m->week != $week) continue;
            if (!isset($scores[$m->id])) {
                $hs = $teamsById[$m->home_team_id]->strength ?? 50;
                $as = $teamsById[$m->away_team_id]->strength ?? 50;
                $res = $this->simulateMatch($hs, $as);
                $scores[$m->id] = $res;
            }
        }
    }

    public function playAll($matches, &$scores, $teamsById)
    {
        foreach ($matches as $m) {
            if (!isset($scores[$m->id])) {
                $hs = $teamsById[$m->home_team_id]->strength ?? 50;
                $as = $teamsById[$m->away_team_id]->strength ?? 50;
                $scores[$m->id] = $this->simulateMatch($hs, $as);
            }
        }
    }
}
