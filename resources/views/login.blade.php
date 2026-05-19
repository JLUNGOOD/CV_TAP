<!DOCTYPE html>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="{{ asset('images/tap.jpeg') }}">
<title>Login CV TAP</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-indigo-700 to-slate-900 overflow-hidden relative">

    <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-300/20 rounded-full blur-3xl"></div>

    <div
        class="relative z-10 bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl rounded-[40px] p-10 w-full max-w-md text-white">

        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold mb-3">Welcome Back</h1>
            <div class="flex justify-center mb-6">

                <div
                    class="w-28 h-28 rounded-full overflow-hidden border border-white/20 bg-white/10 backdrop-blur-xl shadow-[0_8px_32px_rgba(0,0,0,0.3)]">
                    <img src="{{ asset('images/tap.jpeg') }}" alt="Logo" class="w-full h-full object-cover">

                </div>

            </div>
            <p class="text-blue-100">Login to your dashboard</p>
        </div>

        @if (session('error'))
            <div
                class="bg-gradient-to-r from-red-500 to-pink-500 text-white p-4 rounded-2xl mb-5 shadow-xl border border-white/20">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">❌</span>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div
                class="bg-gradient-to-r from-green-400 to-emerald-500 text-white p-4 rounded-2xl mb-5 shadow-xl animate-pulse border border-white/20">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">✅</span>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-2 text-sm">Email</label>
                <input type="email" name="email" placeholder="Enter your email"
                    class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block mb-2 text-sm">Password</label>
                <input type="password" name="password" placeholder="Enter your password"
                    class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <button type="submit"
                class="w-full bg-white text-blue-700 py-4 rounded-2xl font-bold text-lg shadow-lg hover:scale-105 transition-all duration-300">
                Login
            </button>
        </form>

        <p class="text-center text-blue-100 mt-6">
            Don't have an account?
            <a href="/register" class="font-bold text-white hover:underline">Register</a>
        </p>

    </div>

</body>

</html>
