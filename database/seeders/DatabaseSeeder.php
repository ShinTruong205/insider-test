<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\MatchModel;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $t1 = Team::create(['name'=>'Tigers','strength'=>80]);
        $t2 = Team::create(['name'=>'Eagles','strength'=>65]);
        $t3 = Team::create(['name'=>'Sharks','strength'=>55]);
        $t4 = Team::create(['name'=>'Wolves','strength'=>45]);

        $ids = [$t1->id,$t2->id,$t3->id,$t4->id];
        $week = 1;
        for ($i=0;$i<count($ids);$i++) {
            for ($j=$i+1;$j<count($ids);$j++) {
                MatchModel::create(['week'=>$week,'home_team_id'=>$ids[$i],'away_team_id'=>$ids[$j]]);
                $week++;
            }
        }
    }
}
