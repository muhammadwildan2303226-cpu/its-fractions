<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KcComponentsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();
        $kcs = [
            ['code'=>'KC1.1','title'=>'Memahami pecahan sebagai bagian','domain'=>'Bilangan Pecahan','description'=>'Memahami pecahan sebagai bagian dari keseluruhan','difficulty'=>1],
            ['code'=>'KC1.2','title'=>'Pecahan: representasi area','domain'=>'Bilangan Pecahan','description'=>'Representasi pecahan menggunakan area','difficulty'=>1],
            ['code'=>'KC1.3','title'=>'Pecahan: garis bilangan','domain'=>'Bilangan Pecahan','description'=>'Representasi pecahan pada garis bilangan','difficulty'=>1],
            ['code'=>'KC1.4','title'=>'Pecahan: himpunan objek','domain'=>'Bilangan Pecahan','description'=>'Representasi pecahan sebagai bagian objek','difficulty'=>1],

            ['code'=>'KC2.1','title'=>'Menentukan pecahan senilai','domain'=>'Bilangan Pecahan','description'=>'Menentukan pecahan yang setara','difficulty'=>1],
            ['code'=>'KC2.2','title'=>'Mengubah pecahan menjadi senilai','domain'=>'Bilangan Pecahan','description'=>'Mengubah pecahan ke bentuk ekuivalen','difficulty'=>1],
            ['code'=>'KC2.3','title'=>'Unifikasi pembilang & penyebut','domain'=>'Bilangan Pecahan','description'=>'Mengerti hubungan pembilang dan penyebut','difficulty'=>2],

            ['code'=>'KC3.1','title'=>'Pecahan sejati','domain'=>'Bilangan Pecahan','description'=>'Membedakan jenis pecahan','difficulty'=>1],
            ['code'=>'KC3.2','title'=>'Pecahan senama','domain'=>'Bilangan Pecahan','description'=>'Memahami pecahan senama','difficulty'=>1],
            ['code'=>'KC3.3','title'=>'Pecahan campuran','domain'=>'Bilangan Pecahan','description'=>'Konversi pecahan campuran','difficulty'=>2],
            ['code'=>'KC3.4','title'=>'Konversi campuran ↔ biasa','domain'=>'Bilangan Pecahan','description'=>'Konversi antar bentuk pecahan','difficulty'=>2],

            // operasi: penjumlahan
            ['code'=>'KC4.1','title'=>'Penjumlahan penyebut sama','domain'=>'Operasi Pecahan','description'=>'Menjumlahkan pecahan dengan penyebut sama','difficulty'=>1],
            ['code'=>'KC4.2','title'=>'Penjumlahan penyebut berbeda','domain'=>'Operasi Pecahan','description'=>'Menjumlahkan pecahan dengan penyebut berbeda','difficulty'=>2],
            ['code'=>'KC4.3','title'=>'Menghitung KPK penyebut','domain'=>'Operasi Pecahan','description'=>'Menentukan KPK untuk samakan penyebut','difficulty'=>2],
            ['code'=>'KC4.4','title'=>'Standardisasi penyebut','domain'=>'Operasi Pecahan','description'=>'Mengubah pecahan ke penyebut sama','difficulty'=>2],

            // pengurangan
            ['code'=>'KC5.1','title'=>'Pengurangan penyebut sama','domain'=>'Operasi Pecahan','description'=>'Pengurangan pecahan penyebut sama','difficulty'=>1],
            ['code'=>'KC5.2','title'=>'Pengurangan penyebut berbeda','domain'=>'Operasi Pecahan','description'=>'Pengurangan penyebut berbeda','difficulty'=>2],
            ['code'=>'KC5.3','title'=>'KPK untuk pengurangan','domain'=>'Operasi Pecahan','description'=>'Menggunakan KPK untuk pengurangan','difficulty'=>2],
            ['code'=>'KC5.4','title'=>'Pecahan senilai untuk pengurangan','domain'=>'Operasi Pecahan','description'=>'Menggunakan pecahan senilai saat mengurangkan','difficulty'=>2],

            // perkalian
            ['code'=>'KC6.1','title'=>'Perkalian pecahan × bilangan','domain'=>'Operasi Pecahan','description'=>'Mengalikan pecahan dengan bilangan bulat','difficulty'=>1],
            ['code'=>'KC6.2','title'=>'Perkalian pecahan × pecahan','domain'=>'Operasi Pecahan','description'=>'Mengalikan dua pecahan','difficulty'=>2],
            ['code'=>'KC6.3','title'=>'Perkalian pecahan campuran','domain'=>'Operasi Pecahan','description'=>'Perkalian melibatkan pecahan campuran','difficulty'=>2],
            ['code'=>'KC6.4','title'=>'Model konkret perkalian','domain'=>'Operasi Pecahan','description'=>'Memahami model area untuk perkalian','difficulty'=>2],

            // pembagian
            ['code'=>'KC7.1','title'=>'Pembagian dengan bilangan','domain'=>'Operasi Pecahan','description'=>'Pembagian pecahan dengan bilangan bulat','difficulty'=>2],
            ['code'=>'KC7.2','title'=>'Pembagian pecahan dengan pecahan','domain'=>'Operasi Pecahan','description'=>'Pembagian dua pecahan','difficulty'=>2],
            ['code'=>'KC7.3','title'=>'Konsep resiprok','domain'=>'Operasi Pecahan','description'=>'Menggunakan invers untuk membagi pecahan','difficulty'=>2],
            ['code'=>'KC7.4','title'=>'Interpretasi konteks pembagian','domain'=>'Operasi Pecahan','description'=>'Memahami konteks masalah pembagian pecahan','difficulty'=>2],

            // desimal
            ['code'=>'KC8.1','title'=>'Nilai tempat desimal','domain'=>'Desimal','description'=>'Memahami tempat nilai desimal','difficulty'=>1],
            ['code'=>'KC8.2','title'=>'Pecahan → desimal','domain'=>'Desimal','description'=>'Mengubah pecahan ke desimal','difficulty'=>1],
            ['code'=>'KC8.3','title'=>'Desimal → pecahan','domain'=>'Desimal','description'=>'Konversi desimal ke pecahan','difficulty'=>1],
            ['code'=>'KC8.4','title'=>'Penjumlahan desimal','domain'=>'Desimal','description'=>'Menjumlah angka desimal','difficulty'=>1],
            ['code'=>'KC8.5','title'=>'Pengurangan desimal','domain'=>'Desimal','description'=>'Mengurangkan angka desimal','difficulty'=>1],

            // persen
            ['code'=>'KC9.1','title'=>'Konsep persen','domain'=>'Persen','description'=>'Memahami apa itu persen','difficulty'=>1],
            ['code'=>'KC9.2','title'=>'Persen → pecahan','domain'=>'Persen','description'=>'Mengubah persen menjadi pecahan','difficulty'=>1],
            ['code'=>'KC9.3','title'=>'Pecahan → persen','domain'=>'Persen','description'=>'Mengubah pecahan menjadi persen','difficulty'=>1],
            ['code'=>'KC9.4','title'=>'Perhitungan persen','domain'=>'Persen','description'=>'Persentase dalam konteks soal','difficulty'=>2],
            ['code'=>'KC9.5','title'=>'Perbandingan persen','domain'=>'Persen','description'=>'Membandingkan angka dalam persen','difficulty'=>2],

            // perbandingan
            ['code'=>'KC10.1','title'=>'Membandingkan dua nilai','domain'=>'Perbandingan','description'=>'Membandingkan dua nilai pecahan','difficulty'=>1],
            ['code'=>'KC10.2','title'=>'Notasi a:b','domain'=>'Perbandingan','description'=>'Menulis perbandingan a:b','difficulty'=>1],
            ['code'=>'KC10.3','title'=>'Perbandingan anggota','domain'=>'Perbandingan','description'=>'Perbandingan dengan anggota lebih dari dua','difficulty'=>2],
            ['code'=>'KC10.4','title'=>'Menyederhanakan perbandingan','domain'=>'Perbandingan','description'=>'Menyederhanakan rasio','difficulty'=>2],

            // perbandingan senilai/terbalik & skala
            ['code'=>'KC11.1','title'=>'Proporsi dasar','domain'=>'Perbandingan','description'=>'Konsep perbandingan senilai','difficulty'=>2],
            ['code'=>'KC11.2','title'=>'Menyelesaikan proporsi','domain'=>'Perbandingan','description'=>'Mencari nilai pada proporsi','difficulty'=>2],
            ['code'=>'KC12.1','title'=>'Perbandingan berbalik','domain'=>'Perbandingan','description'=>'Hubungan berbalik nilai','difficulty'=>2],
            ['code'=>'KC13.1','title'=>'Konsep skala','domain'=>'Skala','description'=>'Menggunakan skala peta/gambar','difficulty'=>1],
            ['code'=>'KC13.2','title'=>'Konversi jarak skala','domain'=>'Skala','description'=>'Mengubah jarak peta ↔ nyata','difficulty'=>1],
        ];

        foreach ($kcs as $kc) {
            DB::table('kc_components')->insert(array_merge($kc, [
                'created_at'=>$now,'updated_at'=>$now
            ]));
        }
    }
}
