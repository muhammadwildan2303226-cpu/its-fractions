<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MaterialsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $materials = [
            ['title'=>'Pengenalan Pecahan','summary'=>'Pengertian pecahan dan representasinya','content'=>'<p>Materi: pengertian pecahan ...</p>'],
            ['title'=>'Pecahan Senilai & Konversi','summary'=>'Menentukan pecahan senilai','content'=>'<p>Materi: pecahan senilai ...</p>'],
            ['title'=>'Penjumlahan & Pengurangan Pecahan','summary'=>'Penyebut sama dan berbeda','content'=>'<p>Materi: operasi penjumlahan ...</p>'],
            ['title'=>'Perkalian & Pembagian Pecahan','summary'=>'Perkalian dan pembagian pecahan','content'=>'<p>Materi: perkalian dan pembagian ...</p>'],
            ['title'=>'Desimal & Persen','summary'=>'Konversi antara pecahan, desimal, persen','content'=>'<p>Materi: desimal & persen ...</p>'],
            ['title'=>'Perbandingan & Skala','summary'=>'Perbandingan dan skala peta','content'=>'<p>Materi: perbandingan & skala ...</p>'],
        ];

        foreach ($materials as $m) {
            $id = DB::table('materials')->insertGetId(array_merge($m, ['created_at'=>$now,'updated_at'=>$now]));
            // map each material to some KC heuristically
            if ($m['title']=='Pengenalan Pecahan') {
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>1,'created_at'=>$now,'updated_at'=>$now]);
            }
            if ($m['title']=='Pecahan Senilai & Konversi') {
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>5,'created_at'=>$now,'updated_at'=>$now]);
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>6,'created_at'=>$now,'updated_at'=>$now]);
            }
            if ($m['title']=='Penjumlahan & Pengurangan Pecahan') {
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>13,'created_at'=>$now,'updated_at'=>$now]);
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>17,'created_at'=>$now,'updated_at'=>$now]);
            }
            if ($m['title']=='Perkalian & Pembagian Pecahan') {
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>21,'created_at'=>$now,'updated_at'=>$now]);
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>25,'created_at'=>$now,'updated_at'=>$now]);
            }
            if ($m['title']=='Desimal & Persen') {
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>29,'created_at'=>$now,'updated_at'=>$now]);
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>33,'created_at'=>$now,'updated_at'=>$now]);
            }
            if ($m['title']=='Perbandingan & Skala') {
                DB::table('material_kc')->insert(['material_id'=>$id,'kc_component_id'=>37,'created_at'=>$now,'updated_at'=>$now]);
            }
        }
    }
}
