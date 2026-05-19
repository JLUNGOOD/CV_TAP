<header class="bg-white shadow-md px-10 py-5 flex items-center justify-between">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">
            Welcome Back 
        </h2>

        <p class="text-gray-500">
            Manage your business more efficiently
        </p>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit"
            class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-2xl shadow-lg transition-all duration-300 hover:scale-105">
            Logout
        </button>
    </form>

</header>