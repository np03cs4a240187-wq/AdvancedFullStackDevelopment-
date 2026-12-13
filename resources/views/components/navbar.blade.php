<nav class="bg-gray-900 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="text-xl font-semibold tracking-tight text-white" href="{{ route('students.index') }}">Training Institute</a>

        @auth
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-6">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('courses.index') }}"
                        class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                        @if (request()->routeIs('courses.*')) aria-current="page" @endif>
                        Courses
                    </a>
                    <a href="{{ route('students.index') }}"
                        class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                        @if (request()->routeIs('students.*')) aria-current="page" @endif>
                        Students
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm text-gray-300">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="rounded-md border border-gray-600 px-3 py-2 text-sm font-medium text-gray-100 transition hover:border-gray-500 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-900">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        @endauth

        @guest
            <div class="flex flex-wrap items-center gap-2">
                <a class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    @if (request()->routeIs('register')) aria-current="page" @endif
                    href="{{ route('register') }}">Register</a>
                <a class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    @if (request()->routeIs('login')) aria-current="page" @endif
                    href="{{ route('login') }}">Login</a>
            </div>
        @endguest
    </div>
</nav>
