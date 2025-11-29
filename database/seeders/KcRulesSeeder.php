<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KcRulesSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        // rule 1: if Q1 wrong then KC4.1 not_mastered
        DB::table('kc_rules')->insert([
            'title'=>'Q1 wrong -> KC4.1 weak',
            'condition'=>json_encode(['any'=>[['question_id'=>1,'wrong'=>true]]]),
            'action'=>json_encode(['kc'=>'KC4.1','outcome'=>'not_mastered']),
            'priority'=>10,
            'active'=>true,
            'created_at'=>$now,'updated_at'=>$now
        ]);

        // rule 2: if Q2 wrong then KC8.2 not_mastered
        DB::table('kc_rules')->insert([
            'title'=>'Q2 wrong -> KC8.2 weak',
            'condition'=>json_encode(['any'=>[['question_id'=>2,'wrong'=>true]]]),
            'action'=>json_encode(['kc'=>'KC8.2','outcome'=>'not_mastered']),
            'priority'=>10,
            'active'=>true,
            'created_at'=>$now,'updated_at'=>$now
        ]);

        // rule 3: example composite rule: if Q1 wrong AND Q3 wrong -> KC4.2 not_mastered
        DB::table('kc_rules')->insert([
            'title'=>'Q1 & Q3 wrong -> KC4.2 weak',
            'condition'=>json_encode(['all'=>[['question_id'=>1,'wrong'=>true],['question_id'=>3,'wrong'=>true]]]),
            'action'=>json_encode(['kc'=>'KC4.2','outcome'=>'not_mastered']),
            'priority'=>8,
            'active'=>true,
            'created_at'=>$now,'updated_at'=>$now
        ]);
    }
}
