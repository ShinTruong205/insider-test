<?php
namespace App\Services;

class StandingsCalculator
{
    public function calculate($teams, $matches, $scores)
    {
        $table = [];
        foreach ($teams as $t) {
            $table[$t->id] = ['team'=>$t->name,'points'=>0,'gf'=>0,'ga'=>0,'gd'=>0];
        }
        foreach ($matches as $m) {
            if (!isset($scores[$m->id])) continue;
            $hs = $scores[$m->id]['home'];
            $as = $scores[$m->id]['away'];
            $table[$m->home_team_id]['gf'] += $hs;
            $table[$m->home_team_id]['ga'] += $as;
            $table[$m->away_team_id]['gf'] += $as;
            $table[$m->away_team_id]['ga'] += $hs;
            if ($hs > $as) { $table[$m->home_team_id]['points'] += 3; }
            elseif ($hs < $as) { $table[$m->away_team_id]['points'] += 3; }
            else { $table[$m->home_team_id]['points'] += 1; $table[$m->away_team_id]['points'] += 1; }
        }
        foreach ($table as &$r) { $r['gd'] = $r['gf'] - $r['ga']; }
        usort($table, function($a,$b){ if($a['points']==$b['points']){ if($a['gd']==$b['gd']) return $b['gf']-$a['gf']; return $b['gd']-$a['gd']; } return $b['points']-$a['points']; });
        return $table;
    }
}
