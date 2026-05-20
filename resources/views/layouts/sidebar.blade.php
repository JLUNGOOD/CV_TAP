<aside class="w-72 bg-gradient-to-b from-slate-900 to-slate-800 text-white shadow-2xl flex flex-col">

    <div class="p-8 border-b border-slate-700">

        <div class="flex flex-col items-center">

            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-blue-500 shadow-2xl mb-4">
                <img src="{{ asset('images/tap.jpeg') }}" alt="Profile" class="w-full h-full object-cover">
            </div>

            <h1 class="text-2xl font-bold">
                CV TAP
            </h1>

            <p class="text-slate-300 mt-2 text-sm text-center">
                Modern Management System
            </p>

        </div>

    </div>

    <nav class="flex-1 p-5 space-y-4">

        <a href="{{ url('/dashboard') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-700/40 hover:bg-blue-500 transition-all">
            <span class="text-2xl">📊</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/pembagianHarian') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-700/40 hover:bg-blue-500 transition-all">
            <span class="text-2xl">📈</span>
            <span>Pembagian Harian</span>
        </a>

        <!-- <a href="#"
            class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-700/40 hover:bg-blue-500 transition-all">
            <span class="text-2xl">👥</span>
            <span>Users</span>
        </a>

        <a href="#"
            class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-700/40 hover:bg-blue-500 transition-all">
            <span class="text-2xl">📝</span>
            <span>Reports</span> -->
        </a> 

        <a href="{{ url('/calculator') }}"
            class="flex items-center gap-4 px-5 py-4 rounded-2xl bg-slate-700/40 hover:bg-blue-500 transition-all">
            <span class="text-2xl">➗</span>
            <span>Calculator</span>
        </a>

    </nav>

</aside>
