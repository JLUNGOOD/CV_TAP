<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/tap.jpeg') }}">
    <title>Register CV TAP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-700 via-blue-700 to-slate-900 overflow-hidden relative">

    <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-300/20 rounded-full blur-3xl"></div>

    <div
        class="relative z-10 bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl rounded-[40px] p-10 w-full max-w-md text-white">

        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold mb-3">Create Account</h1>
            <div class="flex justify-center mb-6">

                <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-white/30 shadow-2xl">
                    <img src="{{ asset('images/tap.jpeg') }}" alt="Logo" class="w-full h-full object-cover">
                </div>

            </div>
            <p class="text-blue-100">Join your smart dashboard system</p>
        </div>

        <form action="/register" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-2 text-sm">Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name"
                    class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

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

            <div>
                <label class="block mb-2 text-sm">Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm password"
                    class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <button type="submit"
                class="w-full bg-white text-indigo-700 py-4 rounded-2xl font-bold text-lg shadow-lg hover:scale-105 transition-all duration-300">
                Register
            </button>
        </form>

        <p class="text-center text-blue-100 mt-6">
            Already have an account?
            <a href="/login" class="font-bold text-white hover:underline">Login</a>
        </p>

    </div>

</body>

</html>
