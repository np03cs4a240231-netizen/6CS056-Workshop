<nav class="bg-gray-900 text-white border-b border-gray-800">
    <div class="max-w-6xl mx-auto px-4 py-3 sm:px-6 lg:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-6">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200">
                {{ config('app.name', 'Training Institute') }}
            </a>

            @auth
                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('courses.index') }}"
                        class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        Courses
                    </a>
                    <a
                        href="{{ route('students.index') }}"
                        class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        Students
                    </a>
                </div>
            @endauth
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @auth
                <span class="text-sm text-gray-300">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-1.5 rounded-md text-sm font-medium bg-gray-800 text-gray-200 hover:bg-red-600 hover:text-white transition cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endguest

            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>
                <a
                    href="{{ route('register') }}"
                    class="px-3 py-1.5 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>