<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="text-lg font-bold tracking-tight">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 text-sm md:flex-row md:items-center md:gap-3">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    @class([
                        'rounded-md px-3 py-2 transition-colors hover:bg-gray-800',
                        'bg-gray-800 text-white' => request()->routeIs('courses.*'),
                        'text-gray-300' => ! request()->routeIs('courses.*'),
                    ])
                    @if (request()->routeIs('courses.*')) aria-current="page" @endif
                >Courses</a>
                <a
                    href="{{ route('students.index') }}"
                    @class([
                        'rounded-md px-3 py-2 transition-colors hover:bg-gray-800',
                        'bg-gray-800 text-white' => request()->routeIs('students.*'),
                        'text-gray-300' => ! request()->routeIs('students.*'),
                    ])
                    @if (request()->routeIs('students.*')) aria-current="page" @endif
                >Students</a>
                <span class="max-w-48 truncate px-3 py-2 text-gray-300">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full rounded-md border border-gray-600 px-3 py-2 text-left text-gray-200 transition-colors hover:bg-gray-800 md:w-auto">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('register') }}"
                    @class([
                        'rounded-md px-3 py-2 transition-colors hover:bg-gray-800',
                        'bg-gray-800 text-white' => request()->routeIs('register'),
                        'text-gray-300' => ! request()->routeIs('register'),
                    ])
                    @if (request()->routeIs('register')) aria-current="page" @endif
                >Register</a>
                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-md px-3 py-2 transition-colors hover:bg-gray-800',
                        'bg-gray-800 text-white' => request()->routeIs('login'),
                        'text-gray-300' => ! request()->routeIs('login'),
                    ])
                    @if (request()->routeIs('login')) aria-current="page" @endif
                >Login</a>
            @endguest
        </div>
    </div>
</nav>
