<?php
namespace App\Services;

class PredictionEngine
{
    public function estimate($standings, $teams)
    {
        $scores = [];
        $total = 0;
        foreach ($teams as $t) {
            $points = 0;
            foreach ($standings as $s) {
                if ($s['team'] === $t->name) { $points = $s['points']; break; }
            }
            $score = $points + (($t->strength ?? 50) / 10.0);
            $scores[$t->name] = $score;
            $total += $score;
        }
        $result = [];
        foreach ($scores as $team => $val) {
            $result[$team] = $total > 0 ? ($val / $total) * 100.0 : 0;
        }
        return $result;
    }
}
