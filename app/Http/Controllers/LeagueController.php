<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeagueController extends Controller
{
    private array $teams = ['Chelsea', 'Arsenal', 'Liverpool', 'Man City'];

    public function index()
    {
        return view('league.index');
    }

    public function data()
    {
        return response()->json([
            'standings'   => session('standings', $this->initialStandings()),
            'matches'     => session('matches', []),
            'predictions' => session('predictions', []),
        ]);
    }

    public function playWeek()
    {
        $standings = session('standings', $this->initialStandings());
        $matches   = session('matches', []);
        $week      = count($matches) + 1;

        $weekMatches = $this->simulateWeek($standings);
        $matches[$week] = $weekMatches;

        $predictions = $this->generatePredictions($standings, $week);

        session([
            'standings'   => $standings,
            'matches'     => $matches,
            'predictions' => $predictions,
        ]);

        return response()->json(['ok' => true]);
    }

    public function playAll()
    {
        while (count(session('matches', [])) < 10) {
            $this->playWeek();
        }
        return response()->json(['ok' => true]);
    }

    public function reset()
    {
        session()->forget(['standings', 'matches', 'predictions']);
        return response()->json(['ok' => true]);
    }

    private function simulateWeek(array &$standings): array
    {
        $weekMatches = [];
        for ($i = 0; $i < count($this->teams); $i += 2) {
            $home = $this->teams[$i];
            $away = $this->teams[$i + 1];
            $homeScore = rand(0, 3);
            $awayScore = rand(0, 3);

            $weekMatches[] = [
                'id'         => uniqid(),
                'home_team'  => $home,
                'away_team'  => $away,
                'home_score' => $homeScore,
                'away_score' => $awayScore,
            ];

            $this->updateStandings($standings, $home, $away, $homeScore, $awayScore);
        }
        return $weekMatches;
    }

    private function updateStandings(array &$standings, string $home, string $away, int $homeScore, int $awayScore): void
    {
        $standings[$home]['gf'] += $homeScore;
        $standings[$home]['ga'] += $awayScore;
        $standings[$away]['gf'] += $awayScore;
        $standings[$away]['ga'] += $homeScore;

        if ($homeScore > $awayScore) {
            $standings[$home]['points'] += 3;
        } elseif ($homeScore < $awayScore) {
            $standings[$away]['points'] += 3;
        } else {
            $standings[$home]['points']++;
            $standings[$away]['points']++;
        }

        $standings[$home]['gd'] = $standings[$home]['gf'] - $standings[$home]['ga'];
        $standings[$away]['gd'] = $standings[$away]['gf'] - $standings[$away]['ga'];
    }

    private function generatePredictions(array $standings, int $week): array
    {
        if ($week < 4) {
            return [];
        }

        $totalPoints = array_sum(array_column($standings, 'points'));
        $predictions = [];
        foreach ($standings as $team => $s) {
            $prob = $totalPoints > 0 ? round(($s['points'] / $totalPoints) * 100, 2) : 0;
            $predictions[] = ['team' => $team, 'probability' => $prob];
        }
        return $predictions;
    }

    private function initialStandings(): array
    {
        $standings = [];
        foreach ($this->teams as $team) {
            $standings[$team] = [
                'team'   => $team,
                'points' => 0,
                'gf'     => 0,
                'ga'     => 0,
                'gd'     => 0,
            ];
        }
        return $standings;
    }
}
