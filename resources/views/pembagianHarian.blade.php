@extends('layouts.app')

@section('content')
    <form action="{{ route('mbk.setor') }}" method="POST">
        @csrf
        <div class="container mx-auto px-6 py-8">
            <h1 class="text-3xl font-bold mb-8">
                Pembagian Harian Produksi
            </h1>

            {{-- INPUT STOK --}}
            <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
                {{-- Header --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">
                        📦 Input Stok Dan Setor Makaroni
                    </h2>
                    <p class="text-gray-500 mt-2">
                        Masukkan jumlah stok yang siap disetorkan untuk setiap produk.
                    </p>
                </div>

                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <div class="w-2 h-8 bg-red-500 rounded mr-3"></div>
                        <h3 class="text-lg font-bold text-gray-700">
                            Stok Makaroni
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5">

                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <label class="block font-semibold text-red-700 mb-2">🌶️ Pedas</label>
                            <input type="number" id="pedas" placeholder="0" name="stokPedas"
                                value="{{ old('stokPedas', $stokPedas ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-400">
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <label class="block font-semibold text-blue-700 mb-2">🧂 Asin</label>
                            <input type="number" id="asin" placeholder="0" name="stokAsin"
                                value="{{ old('stokAsin', $stokAsin ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-400">
                        </div>

                        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                            <label class="block font-semibold text-yellow-700 mb-2">🧄 Bawang</label>
                            <input type="number" id="bawang" placeholder="0" name="stokBawang"
                                value="{{ old('stokBawang', $stokBawang ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-yellow-400">
                        </div>

                        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                            <label class="block font-semibold text-green-700 mb-2">🍃 Daun Jeruk</label>
                            <input type="number" id="pdj" placeholder="0" name="stokDaunJeruk"
                                value="{{ old('stokDaunJeruk', $stokDaunJeruk ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-green-400">
                        </div>

                        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                            <label class="block font-semibold text-orange-700 mb-2">🍜 Mi Goreng</label>
                            <input type="number" id="mg" placeholder="0" name="stokMiGoreng"
                                value="{{ old('stokMiGoreng', $stokMiGoreng ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-400">
                        </div>

                    </div>
                </div>

                {{-- MAKARONI --}}
                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <div class="w-2 h-8 bg-indigo-500 rounded mr-3"></div>
                        <h3 class="text-lg font-bold text-gray-700">
                            Setor Makaroni Rasa Baru
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                        <div class="bg-pink-50 border border-pink-200 rounded-xl p-4">
                            <label class="block font-semibold text-pink-700 mb-2">🧄 Bawang</label>
                            <input type="number" id="bawang" placeholder="0" name="setorBawang"
                                value="{{ old('stokBawang', $stokBawang ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-pink-400">
                        </div>

                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                            <label class="block font-semibold text-amber-700 mb-2">🍃 Daun Jeruk</label>
                            <input type="number" id="daun_jeruk" placeholder="0" name="setorDaunJeruk"
                                value="{{ old('stokDaunJeruk', $stokDaunJeruk ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-amber-400">
                        </div>

                        <div class="bg-purple-50 border border-purple-200 rounded-xl p-4">
                            <label class="block font-semibold text-purple-700 mb-2">🍜 Mi Goreng</label>
                            <input type="number" id="mi_goreng" placeholder="0" name="setorMiGoreng"
                                value="{{ old('stokMiGoreng', $stokMiGoreng ?? '') }}"
                                class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-400">
                        </div>

                    </div>
                </div>

                {{-- Tombol --}}

                <div class="border-t pt-6 text-center">
                    <button
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold px-10 py-3 rounded-xl shadow-lg transition"
                        type="submit">
                        🔄 Hitung Pembagian
                    </button>
                </div>


            </div>

            @if (isset($shift1[0]) && is_array($shift1[0]))
                {{-- SHIFT 1 --}}
                <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 mb-8 border border-gray-100">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-2xl font-bold text-blue-700">
                            🌞 Shift 1
                        </h2>

                        <span class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow">
                            Total: {{ count($shift1) }} Orang
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">

                            <thead>
                                <tr class="bg-blue-600 text-white">
                                    <th class="px-4 py-3 text-center rounded-tl-lg">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3 text-center">Role</th>
                                    <th class="px-4 py-3 text-center">Asin</th>
                                    <th class="px-4 py-3 text-center">Pedas</th>
                                    <th class="px-4 py-3 text-center">Bawang</th>
                                    <th class="px-4 py-3 text-center">Daun Jeruk</th>
                                    <th class="px-4 py-3 text-center">Mi Goreng</th>
                                    <th class="px-4 py-3 text-center rounded-tr-lg">
                                        Jumlah Setor
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($shift1 as $index => $mbk)
                                    <tr class="border-b hover:bg-blue-50 transition">

                                        <td class="px-4 py-3 text-center font-medium">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($mbk['QC'] ?? false)
                                                <span
                                                    class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-bold">
                                                    {{ $mbk['nama'] }} (QC)
                                                </span>
                                            @else
                                                <span class="font-semibold text-gray-800">
                                                    {{ $mbk['nama'] }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">
                                                {{ $mbk['role'] }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center">{{ $mbk['asin'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['pedas'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['bawang'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['daun_jeruk'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['mi_goreng'] }}</td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold">
                                                {{ $mbk['total'] }}
                                            </span>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>

                {{-- SHIFT 2 --}}
                <div class="bg-white shadow-xl rounded-2xl p-6 mb-8 border border-gray-100">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-2xl font-bold text-blue-700">
                            🌙 Shift 2
                        </h2>

                        <span class="bg-purple-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow">
                            Total: {{ count($shift2) }} Orang
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">

                            <thead>
                                <tr class="bg-purple-600 text-white">
                                    <th class="px-4 py-3 text-center rounded-tl-lg">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3 text-center">Role</th>
                                    <th class="px-4 py-3 text-center">Asin</th>
                                    <th class="px-4 py-3 text-center">Pedas</th>
                                    <th class="px-4 py-3 text-center">Bawang</th>
                                    <th class="px-4 py-3 text-center">Daun Jeruk</th>
                                    <th class="px-4 py-3 text-center">Mi Goreng</th>
                                    <th class="px-4 py-3 text-center rounded-tr-lg">
                                        Jumlah Setor
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($shift2 as $index => $mbk)
                                    <tr class="border-b hover:bg-purple-50 transition">

                                        <td class="px-4 py-3 text-center font-medium">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($mbk['QC'] ?? false)
                                                <span
                                                    class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-bold">
                                                    {{ $mbk['nama'] }} (QC)
                                                </span>
                                            @else
                                                <span class="font-semibold text-gray-800">
                                                    {{ $mbk['nama'] }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">
                                                {{ $mbk['role'] }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center">{{ $mbk['asin'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['pedas'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['bawang'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['daun_jeruk'] }}</td>
                                        <td class="px-4 py-3 text-center">{{ $mbk['mi_goreng'] }}</td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold">
                                                {{ $mbk['total'] }}
                                            </span>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 border border-gray-100">

                        <div class="flex items-center mb-6">
                            <div class="w-2 h-8 bg-blue-500 rounded mr-3"></div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                📊 Ringkasan Produksi Hari Ini
                            </h2>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

                            <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🌶️ Pedas</p>
                                <p class="text-3xl font-bold text-red-600">
                                    {{ $totalPedasDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🧂 Asin</p>
                                <p class="text-3xl font-bold text-blue-600">
                                    {{ $totalAsinDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🧄 Bawang</p>
                                <p class="text-3xl font-bold text-yellow-600">
                                    {{ $totalBawangDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🍃 Daun Jeruk</p>
                                <p class="text-3xl font-bold text-green-600">
                                    {{ $totalPdjDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🍜 Mi Goreng</p>
                                <p class="text-3xl font-bold text-orange-600">
                                    {{ $totalMgDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                        </div>

                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 border border-gray-100">

                        <div class="flex items-center mb-6">
                            <div class="w-2 h-8 bg-green-500 rounded mr-3"></div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                📦 Sisa Stok Setelah Produksi
                            </h2>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

                            <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🌶️ Pedas</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['pedas'] ?? null <= 20 ? 'text-red-700' : 'text-red-500' }}">
                                    {{ $sisaStok['pedas'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🧂 Asin</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['asin'] ?? null <= 20 ? 'text-red-700' : 'text-blue-500' }}">
                                    {{ $sisaStok['asin'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🧄 Bawang</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['bawang'] ?? null <= 20 ? 'text-red-700' : 'text-yellow-600' }}">
                                    {{ $sisaStok['bawang'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🍃 Daun Jeruk</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['daun_jeruk'] ?? null <= 20 ? 'text-red-700' : 'text-green-600' }}">
                                    {{ $sisaStok['daun_jeruk'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🍜 Mi Goreng</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['mi_goreng'] ?? null <= 20 ? 'text-red-700' : 'text-orange-600' }}">
                                    {{ $sisaStok['mi_goreng'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                        </div>

                    </div>
                </div>
            @else
                {{-- SHIFT 1 --}}
                <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 mb-8 border border-gray-100">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-2xl font-bold text-blue-700">
                            🌞 Shift 1
                        </h2>

                        <span class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow">
                            Total: {{ count($shift1) }} Orang
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">

                            <thead>
                                <tr class="bg-blue-600 text-white">
                                    <th class="px-4 py-3 text-center rounded-tl-lg">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3 text-center">Role</th>
                                    <th class="px-4 py-3 text-center">Asin</th>
                                    <th class="px-4 py-3 text-center">Pedas</th>
                                    <th class="px-4 py-3 text-center">Bawang</th>
                                    <th class="px-4 py-3 text-center">Daun Jeruk</th>
                                    <th class="px-4 py-3 text-center">Mi Goreng</th>
                                    <th class="px-4 py-3 text-center rounded-tr-lg">
                                        Jumlah Setor
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($shift1 as $index => $mbk)
                                    <tr class="border-b hover:bg-blue-50 transition">

                                        <td class="px-4 py-3 text-center font-medium">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            {{ $mbk->nama_mbak }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">
                                                
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold">
                                                {{ 0 }}
                                            </span>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                </div>

                {{-- SHIFT 2 --}}
                <div class="bg-white shadow-xl rounded-2xl p-6 mb-8 border border-gray-100">

                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-2xl font-bold text-blue-700">
                            🌙 Shift 2
                        </h2>

                        <span class="bg-purple-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow">
                            Total: {{ count($shift2) }} Orang
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">

                            <thead>
                                <tr class="bg-purple-600 text-white">
                                    <th class="px-4 py-3 text-center rounded-tl-lg">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3 text-center">Role</th>
                                    <th class="px-4 py-3 text-center">Asin</th>
                                    <th class="px-4 py-3 text-center">Pedas</th>
                                    <th class="px-4 py-3 text-center">Bawang</th>
                                    <th class="px-4 py-3 text-center">Daun Jeruk</th>
                                    <th class="px-4 py-3 text-center">Mi Goreng</th>
                                    <th class="px-4 py-3 text-center rounded-tr-lg">
                                        Jumlah Setor
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($shift2 as $index => $mbk)
                                    <tr class="border-b hover:bg-purple-50 transition">

                                        <td class="px-4 py-3 text-center font-medium">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-4 py-3 text-center    ">
                                            {{ $mbk->nama_mbak }}
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">
                                                
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>
                                        <td class="px-4 py-3 text-center">{{ 0 }}</td>

                                        <td class="px-4 py-3 text-center">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-bold">
                                                {{ 0 }}
                                            </span>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 border border-gray-100">

                        <div class="flex items-center mb-6">
                            <div class="w-2 h-8 bg-blue-500 rounded mr-3"></div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                📊 Ringkasan Produksi Hari Ini
                            </h2>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

                            <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🌶️ Pedas</p>
                                <p class="text-3xl font-bold text-red-600">
                                    {{ $totalPedasDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🧂 Asin</p>
                                <p class="text-3xl font-bold text-blue-600">
                                    {{ $totalAsinDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🧄 Bawang</p>
                                <p class="text-3xl font-bold text-yellow-600">
                                    {{ $totalBawangDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🍃 Daun Jeruk</p>
                                <p class="text-3xl font-bold text-green-600">
                                    {{ $totalPdjDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 text-center">
                                <p class="text-gray-500 text-sm">🍜 Mi Goreng</p>
                                <p class="text-3xl font-bold text-orange-600">
                                    {{ $totalMgDiproduksi ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung</p>
                            </div>

                        </div>

                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-6 mt-8 border border-gray-100">

                        <div class="flex items-center mb-6">
                            <div class="w-2 h-8 bg-green-500 rounded mr-3"></div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                📦 Sisa Stok Setelah Produksi
                            </h2>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-5 gap-5">

                            <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🌶️ Pedas</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['pedas'] ?? null <= 20 ? 'text-red-700' : 'text-red-500' }}">
                                    {{ $sisaStok['pedas'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🧂 Asin</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['asin'] ?? null <= 20 ? 'text-red-700' : 'text-blue-500' }}">
                                    {{ $sisaStok['asin'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🧄 Bawang</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['bawang'] ?? null <= 20 ? 'text-red-700' : 'text-yellow-600' }}">
                                    {{ $sisaStok['bawang'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🍃 Daun Jeruk</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['daun_jeruk'] ?? null <= 20 ? 'text-red-700' : 'text-green-600' }}">
                                    {{ $sisaStok['daun_jeruk'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 text-center">
                                <p class="text-sm text-gray-500">🍜 Mi Goreng</p>
                                <p
                                    class="text-3xl font-bold {{ $sisaStok['mi_goreng'] ?? null <= 20 ? 'text-red-700' : 'text-orange-600' }}">
                                    {{ $sisaStok['mi_goreng'] ?? null }}
                                </p>
                                <p class="text-xs text-gray-500">Karung Tersisa</p>
                            </div>

                        </div>

                    </div>
                </div>
            @endif
        </div>
    </form>
@endsection
