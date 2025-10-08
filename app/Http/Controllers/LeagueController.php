<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LeagueService;

class LeagueController extends Controller
{
    public function __construct(private LeagueService $leagueService)
    {
    }

    public function index()
    {
        return view('league.index');
    }

    public function data()
    {
        return response()->json($this->leagueService->getData());
    }

    public function playWeek()
    {
        $this->leagueService->playWeek();
        return response()->json(['ok' => true]);
    }

    public function playAll()
    {
        $this->leagueService->playAll();
        return response()->json(['ok' => true]);
    }

    public function reset()
    {
        $this->leagueService->reset();
        return response()->json(['ok' => true]);
    }
}
