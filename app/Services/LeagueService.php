<?php
namespace App\Services;

use App\Models\MatchModel;
use App\Models\Team;

class LeagueService
{
    public function __construct(
        private PredictionEngine $predictionEngine,
        private MatchSimulator $matchSimulator,
        private StandingsCalculator $standingsCalculator,
    ) {
    }

    public function getData(): array
    {
        $teams = Team::all();
        $matches = MatchModel::with(['homeTeam','awayTeam'])->orderBy('week')->get();
        $scores = session('scores', []);

        $standings = $this->standingsCalculator->calculate($teams, $matches, $scores);

        $matchesByWeek = [];
        foreach ($matches as $m) {
            $s = $scores[$m->id] ?? null;
            $matchesByWeek[$m->week][] = [
                'id' => $m->id,
                'home_team' => $m->homeTeam->name,
                'away_team' => $m->awayTeam->name,
                'home_score' => $s['home'] ?? null,
                'away_score' => $s['away'] ?? null,
            ];
        }

        $predictions = $this->generatePredictions($standings, $teams, $scores);

        return [
            'standings'   => $standings,
            'matches'     => $matchesByWeek,
            'predictions' => $predictions,
        ];
    }

    public function playWeek(): void
    {
        $teams = Team::all();
        $teamsById = $teams->keyBy('id');
        $matches = MatchModel::with(['homeTeam','awayTeam'])->orderBy('week')->get();
        $scores = session('scores', []);

        $weeks = $matches->pluck('week')->unique()->values();
        $nextWeek = null;
        foreach ($weeks as $week) {
            $hasUnplayed = false;
            foreach ($matches as $m) {
                if ($m->week != $week) continue;
                if (!isset($scores[$m->id])) { $hasUnplayed = true; break; }
            }
            if ($hasUnplayed) { $nextWeek = $week; break; }
        }
        if ($nextWeek === null) {
            return; // nothing to play
        }

        $this->matchSimulator->playWeek($nextWeek, $matches, $scores, $teamsById);
        session(['scores' => $scores]);
    }

    public function playAll(int $ignored = 0): void
    {
        // Play all remaining weeks sequentially
        while (true) {
            $teams = Team::all();
            $teamsById = $teams->keyBy('id');
            $matches = MatchModel::with(['homeTeam','awayTeam'])->orderBy('week')->get();
            $scores = session('scores', []);

            $weeks = $matches->pluck('week')->unique()->values();
            $nextWeek = null;
            foreach ($weeks as $week) {
                $hasUnplayed = false;
                foreach ($matches as $m) {
                    if ($m->week != $week) continue;
                    if (!isset($scores[$m->id])) { $hasUnplayed = true; break; }
                }
                if ($hasUnplayed) { $nextWeek = $week; break; }
            }
            
            if ($nextWeek === null) {
                break; // no more weeks to play
            }

            $this->matchSimulator->playWeek($nextWeek, $matches, $scores, $teamsById);
            session(['scores' => $scores]);
        }
    }

    public function reset(): void
    {
        session()->forget(['scores']);
    }

    private function generatePredictions(array $standings, $teams, array $scores): array
    {
        $playedCount = count($scores);
        if ($playedCount < (int) config('league.predictions_min_played', 4)) {
            return [];
        }
        $probsByTeam = $this->predictionEngine->estimate($standings, $teams);
        $result = [];
        foreach ($probsByTeam as $team => $prob) {
            $result[] = ['team' => $team, 'probability' => round($prob, 2)];
        }
        return $result;
    }
}


