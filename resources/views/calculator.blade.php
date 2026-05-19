@extends('layouts.app')

@section('content')
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-gray-800 mb-3">
            Calculator Dashboard
        </h1>

        <p class="text-gray-500 text-lg">
            Smart calculation management for your business.
        </p>
    </div>

    <form action="{{ route('calculator.calculate') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            {{-- PEDAS --}}
            <div
                class="bg-white rounded-[30px] shadow-xl p-8 hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl">
                        📦
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            PEDAS
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Hitung kebutuhan produk
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block mb-2 text-gray-600 font-medium">
                            Sisa Bal Goreng Pedas
                        </label>

                        <input type="number" min="0" step="0.01" name="sisa_bal_pedas"
                            placeholder="Masukkan Jumlah" value="{{ old('sisa_bal_pedas', $sisa_bal_pedas ?? '') }}"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                </div>

            </div>

            {{-- ASIN --}}
            <div
                class="bg-white rounded-[30px] shadow-xl p-8 hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">
                        📦
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            ASIN
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Hitung kebutuhan produk
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block mb-2 text-gray-600 font-medium">
                            Sisa Bal Goreng Asin
                        </label>

                        <input type="number" min="0" step="0.01" name="sisa_bal_asin"
                            placeholder="Masukkan Jumlah" value="{{ old('sisa_bal_asin', $sisa_bal_asin ?? '') }}"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                </div>

            </div>

            {{-- KARUNG PEDAS --}}
            <div
                class="bg-white rounded-[30px] shadow-xl p-8 hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl">
                        🛍️
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            KARUNG PEDAS
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Hitung kebutuhan produk
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block mb-2 text-gray-600 font-medium">
                            Sisa Karung Makaroni Pedas
                        </label>

                        <input type="number" min="0" step="0.01" name="sisa_karung_pedas"
                            placeholder="Masukkan Jumlah" value="{{ old('sisa_karung_pedas', $sisa_karung_pedas ?? '') }}"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                </div>

            </div>

            {{-- KARUNG ASIN --}}
            <div
                class="bg-white rounded-[30px] shadow-xl p-8 hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-orange-100 flex items-center justify-center text-3xl">
                        🛍️
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            KARUNG ASIN
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Hitung kebutuhan produk
                        </p>
                    </div>
                </div>

                <div class="space-y-5">

                    <div>
                        <label class="block mb-2 text-gray-600 font-medium">
                            Sisa Karung Makaroni Asin
                        </label>

                        <input type="number" min="0" step="0.01" name="sisa_karung_asin"
                            placeholder="Masukkan Jumlah" value="{{ old('sisa_karung_asin', $sisa_karung_asin ?? '') }}"
                            class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                </div>

            </div>
            {{-- GORENG KRECEK --}}
            <div
                class="bg-white rounded-[30px] shadow-xl p-8 hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 md:col-span-2">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-3xl">
                        🏭
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            PRODUKSI GORENG
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Input jumlah krecek yang akan digoreng
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-gray-600 font-medium">
                        Jumlah Krecek Goreng
                    </label>

                    <input type="number" min="0" step="0.01" name="jumlah_krecek"
                        placeholder="Masukkan jumlah krecek" value="{{ old('jumlah_krecek', $jumlah_krecek ?? '') }}"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="md:col-span-2 flex justify-center gap-5 mt-2">

                {{-- BUTTON HITUNG --}}
                <button type="submit"
                    class="group relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-600 text-white px-12 py-5 rounded-[28px] font-extrabold text-xl shadow-2xl transition-all duration-500 hover:scale-105 hover:-translate-y-1">

                    <span class="relative z-10 flex items-center gap-3">🏭  HITUNG PRODUKSI</span>

                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-all duration-500">
                    </div>

                </button>

                {{-- BUTTON RESET --}}
                <a href="{{ route('calculator') }}"
                    class="group relative overflow-hidden bg-gradient-to-r from-gray-500 to-gray-700 hover:from-gray-600 hover:to-gray-800 text-white px-10 py-5 rounded-[28px] font-extrabold text-xl shadow-2xl transition-all duration-500 hover:scale-105 hover:-translate-y-1">

                    <span class="relative z-10 flex items-center gap-3">
                        🔄
                        RESET
                    </span>

                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-all duration-500">
                    </div>

                </a>

            </div>

            {{-- HASIL PEDAS --}}
            <div class="bg-white rounded-[30px] shadow-xl p-8 border border-gray-100">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-pink-100 flex items-center justify-center text-3xl">
                        🧺
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            BALL PEDAS
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Hasil produksi
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-gray-600 font-medium">
                        Buat Bal Goreng Pedas
                    </label>

                    <input type="number" value="{{ round($buat_pedas ?? 0, 2) }}" readonly
                        class="w-full px-5 py-4 rounded-2xl bg-pink-50 border border-pink-200 font-bold text-pink-600 text-2xl">
                </div>

            </div>

            {{-- HASIL ASIN --}}
            <div class="bg-white rounded-[30px] shadow-xl p-8 border border-gray-100">

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 flex items-center justify-center text-3xl">
                        🧺
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            BALL ASIN
                        </h2>

                        <p class="text-gray-500 text-sm">
                            Hasil produksi
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-gray-600 font-medium">
                        Buat Bal Goreng Asin
                    </label>

                    <input type="number" value="{{ round($buat_asin ?? 0, 2) }}" readonly
                        class="w-full px-5 py-4 rounded-2xl bg-indigo-50 border border-indigo-200 font-bold text-indigo-600 text-2xl">
                </div>

            </div>
           
            {{-- <div class="md:col-span-2">

                <div class="bg-gradient-to-r from-red-500 to-pink-500 rounded-[30px] p-8 shadow-2xl text-white">

                    <div class="flex items-center gap-4 mb-4">
                        <div class="text-5xl">
                            🔥
                        </div>

                        <div>
                            <h2 class="text-3xl font-extrabold">
                                TOTAL BAL GORENG BARU
                            </h2>

                            <p class="text-white/80">
                                Hasil goreng dari krecek
                            </p>
                        </div>
                    </div>

                    <div class="text-6xl font-black">
                       
                    </div>

                </div>

            </div> --}}

           
            {{-- <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100">

                    <h3 class="text-xl font-bold text-purple-700 mb-3">
                        TOTAL KARUNG PEDAS
                    </h3>

                    <p class="text-5xl font-extrabold text-purple-600">
                    </p>

                </div>

                <div class="bg-white rounded-3xl p-6 shadow-xl border border-gray-100">

                    <h3 class="text-xl font-bold text-orange-700 mb-3">
                        TOTAL KARUNG ASIN
                    </h3>

                    <p class="text-5xl font-extrabold text-orange-600">
                    
                    </p>

                </div>

            </div> --}}

        </div>

    </form>
@endsection
