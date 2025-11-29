<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Halaman daftar KC / materi
     */
    public function index()
    {
        $materials = [
            1 => 'Penjumlahan Pecahan',
            2 => 'Pengurangan Pecahan',
            3 => 'Perkalian Pecahan',
            4 => 'Pembagian Pecahan',
            5 => 'Perbandingan Pecahan',
            6 => 'Pecahan ke Desimal',
        ];

        return view('student.materials', compact('materials'));
    }

    /**
     * Halaman detail materi sesuai KC
     */
    public function show($kc)
    {
        $materials = $this->getMaterials();

        // Jika KC tidak tersedia → 404
        if (!isset($materials[$kc])) {
            abort(404, "Materi KC tidak ditemukan.");
        }

        return view('student.material_detail', [
            'kc' => $kc,
            'material' => $materials[$kc]
        ]);
    }

    /**
     * Kumpulan materi premium lengkap untuk setiap KC
     */
    private function getMaterials()
    {
        return [

/* ============================================================
   KC 1 – PENJUMLAHAN PECAHAN
   ============================================================ */
1 => [
    'title' => 'Penjumlahan Pecahan',
    'content' => '
    <h3>📘 Apa itu Penjumlahan Pecahan?</h3>
    <p>
    Penjumlahan pecahan adalah proses menambahkan dua atau lebih pecahan dengan pembilang dan penyebut.
    Penjumlahan perlu dilakukan dengan penyebut yang sama. Jika berbeda, samakan penyebut terlebih dahulu.
    </p>

    <h3>📌 1. Penjumlahan dengan Penyebut Sama</h3>
    <p>
    Contoh:<br>
    4/9 + 2/9 = (4 + 2) / 9 = <b>6/9 = 2/3</b>
    </p>

    <h4>Kesalahan Umum:</h4>
    <ul>
        <li>Menjumlahkan penyebut: ❌ 4/9 + 2/9 = 6/18</li>
        <li>Lupa menyederhanakan hasil.</li>
    </ul>

    <h3>📌 2. Penjumlahan dengan Penyebut Berbeda</h3>
    <p>
    Langkah:<br>
    1️⃣ Cari KPK penyebut<br>
    2️⃣ Ubah jadi pecahan senilai<br>
    3️⃣ Jumlahkan pembilang<br>
    4️⃣ Sederhanakan<br>
    </p>

    <p>
    Contoh:<br>
    1/6 + 1/4 = 2/12 + 3/12 = <b>5/12</b>
    </p>

    <h3>📌 3. Pecahan Campuran</h3>
    <p>
    Contoh:<br>
    1 1/4 + 2 2/3 = 5/4 + 8/3 = 47/12 = <b>3 11/12</b>
    </p>

    <h3>✨ Rangkuman</h3>
    <ul>
        <li>Samakan penyebut</li>
        <li>Ubah pecahan campuran ke pecahan biasa</li>
        <li>Sederhanakan hasil</li>
    </ul>
    '
],

/* ============================================================
   KC 2 – PENGURANGAN PECAHAN
   ============================================================ */
2 => [
    'title' => 'Pengurangan Pecahan',
    'content' => '
    <h3>📘 Pengurangan Pecahan</h3>
    <p>
    Pengurangan pecahan sama prinsipnya dengan penjumlahan.
    Penyebut harus sama sebelum mengurangi pembilang.
    </p>

    <h3>📌 1. Penyebut Sama</h3>
    <p>
    7/10 − 3/10 = <b>4/10 = 2/5</b>
    </p>

    <h3>📌 2. Penyebut Berbeda</h3>
    <p>
    5/6 − 1/4<br>
    KPK = 12<br>
    10/12 − 3/12 = <b>7/12</b>
    </p>

    <h3>✨ Kesalahan Umum</h3>
    <ul>
        <li>Mengurangi penyebut (salah)</li>
        <li>Lupa menyederhanakan hasil</li>
    </ul>
    '
],

/* ============================================================
   KC 3 – PERKALIAN PECAHAN
   ============================================================ */
3 => [
    'title' => 'Perkalian Pecahan',
    'content' => '
    <h3>📘 Perkalian Pecahan</h3>
    <p>
    Perkalian pecahan paling mudah: pembilang × pembilang, penyebut × penyebut.
    </p>

    <p>
    Contoh:<br>
    2/3 × 4/5 = <b>8/15</b>
    </p>

    <h3>✨ Tips:</h3>
    <ul>
        <li>Coret bilangan yang bisa disederhanakan sebelum mengalikan</li>
    </ul>
    '
],

/* ============================================================
   KC 4 – PEMBAGIAN PECAHAN
   ============================================================ */
4 => [
    'title' => 'Pembagian Pecahan',
    'content' => '
    <h3>📘 Pembagian Pecahan</h3>
    <p>
    Caranya adalah mengalikan pecahan pertama dengan kebalikan pecahan kedua.
    </p>

    <p>
    Contoh:<br>
    3/4 ÷ 2/5 = 3/4 × 5/2 = <b>15/8</b>
    </p>

    <ul>
        <li>Jangan lupa membalik pecahan kedua!</li>
    </ul>
    '
],

/* ============================================================
   KC 5 – PERBANDINGAN PECAHAN
   ============================================================ */
5 => [
    'title' => 'Perbandingan Pecahan',
    'content' => '
    <h3>📘 Perbandingan Pecahan</h3>
    <p>
    Untuk membandingkan pecahan:
    </p>

    <ul>
        <li>Samakan penyebut</li>
        <li>Ubah ke desimal</li>
        <li>Gunakan perkalian silang</li>
    </ul>

    <p>
    Contoh:<br>
    2/3 ? 3/4 → 8 < 9 → 3/4 lebih besar
    </p>
    '
],

/* ============================================================
   KC 6 – PECAHAN KE DESIMAL
   ============================================================ */
6 => [
    'title' => 'Pecahan ke Desimal',
    'content' => '
    <h3>📘 Mengubah Pecahan ke Desimal</h3>
    <p>
    Dilakukan dengan membagi pembilang oleh penyebut.
    </p>

    <p>
    Contoh:<br>
    1/4 = 0.25<br>
    3/5 = 0.6<br>
    7/8 = 0.875
    </p>

    <p>
    Contoh campuran:<br>
    2 1/4 = 2.25
    </p>

    <p>
    Catatan:<br>
    Desimal berulang terjadi jika pembagian tidak habis.
    </p>
    '
],

        ];
    }
}
