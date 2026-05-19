@extends('layouts.app')

@section('content')
    @if (session('error'))
        <div id="alert-error"
            class="fixed top-5 right-5 z-50 bg-gradient-to-r from-red-500 to-pink-500 text-white px-6 py-4 rounded-2xl shadow-2xl border border-white/20 transition-all duration-500">

            <div class="flex items-center gap-3">
                <span class="text-2xl">❌</span>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if (session('success'))
        <div id="alert-success"
            class="fixed top-5 right-5 z-50 bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl border border-white/20 transition-all duration-500">

            <div class="flex items-center gap-3">
                <span class="text-2xl">✅</span>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <script>
        setTimeout(() => {
            const success = document.getElementById('alert-success');
            const error = document.getElementById('alert-error');

            if (success) {
                success.classList.add('opacity-0', 'translate-x-10');

                setTimeout(() => {
                    success.remove();
                }, 500);
            }

            if (error) {
                error.classList.add('opacity-0', 'translate-x-10');

                setTimeout(() => {
                    error.remove();
                }, 500);
            }
        }, 3000);
    </script>
    <section>
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-[32px] p-12 text-white shadow-2xl">

            <div class="max-w-2xl">

                <h1 class="text-5xl font-extrabold leading-tight mb-6">
                    Smart Dashboard for Your Business
                </h1>

                <p class="text-lg text-blue-100 mb-8">
                    Build a modern workflow with analytics, reports,
                    user management, and monitoring in one dashboard.
                </p>

                <div class="flex gap-4">

                    <button class="bg-white text-blue-700 px-8 py-4 rounded-2xl font-semibold">
                        Explore Features
                    </button>

                    <button class="border border-white px-8 py-4 rounded-2xl font-semibold">
                        Learn More
                    </button>

                </div>

            </div>

        </div>
    </section>
@endsection
