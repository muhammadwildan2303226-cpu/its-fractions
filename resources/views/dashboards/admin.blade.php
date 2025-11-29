@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-2xl font-bold">Halo, {{ $user->name }} ⚙️</h2>
        <p class="text-gray-600 mt-1">Dashboard Admin — manajemen sistem, user, dan konfigurasi rule.</p>

        <div class="mt-6 flex gap-4">
            <a href="#" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow">Kelola User</a>
            <a href="#" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow">Atur Rule</a>
            <a href="#" class="px-4 py-2 bg-green-600 text-white rounded-lg shadow">Backup DB</a>
        </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow">
        <h4 class="text-xl font-semibold mb-2">Konfigurasi Sistem</h4>
        <p class="text-gray-600">Atur rule engine, import/export data, dan kelola konten.</p>
    </div>
</div>
@endsection
