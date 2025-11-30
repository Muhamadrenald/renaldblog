<nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="shrink-0">
                    <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
                        alt="Your Company" class="size-8" />
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <x-my-nav-link href="/" :current="request()->is('/')">Home</x-my-nav-link>
                        <x-my-nav-link href="/posts" :current="request()->is('posts')">Blog</x-my-nav-link>
                        <x-my-nav-link href="/about" :current="request()->is('about')">About</x-my-nav-link>
                        <x-my-nav-link href="/contact" :current="request()->is('contact')">Contact</x-my-nav-link>
                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">

                    <!-- Profile dropdown -->
                    <div class="relative ml-3" x-data="{ isOpen: false }">
                        <div>
                            @if (Auth::check())
                                <!-- Button dropdown -->
                                <button @click="isOpen = !isOpen"
                                    :class="{ 'ring-2 ring-white ring-offset-2 ring-offset-gray-800': isOpen }"
                                    class="relative flex max-w-xs items-center rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800 transition-all duration-200 hover:ring-2 hover:ring-gray-400 hover:ring-offset-2 hover:ring-offset-gray-800 cursor-pointer">
                                    <span class="sr-only">Open user menu</span>
                                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/default-avatar.png') }}"
                                        alt="{{ Auth::user()->name }}" class="size-8 rounded-full" />
                                    <div class="ml-3 text-gray-300 text-sm font-medium">{{ Auth::user()->name }}</div>
                                    <div class="ms-1 text-gray-300">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            @else
                                <a href="/login" class="text-gray-300 text-sm font-medium">Login</a>
                                <span class="text-gray-300">|</span>
                                <a href="/register" class="text-gray-300 text-sm font-medium">Register</a>
                            @endif
                        </div>

                        <!-- Dropdown menu -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 z-50 mt-2 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5">
                            <a href="/profile"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">Your
                                Profile</a>
                            <a href="/dashboard"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">Settings</a>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200 cursor-pointer">Log
                                    out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="-mr-2 flex md:hidden">
                <!-- Mobile menu button -->
                <div x-data="{ mobileMenuOpen: false }">
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        :class="{ 'ring-2 ring-white ring-offset-2 ring-offset-gray-800': mobileMenuOpen }"
                        class="relative inline-flex items-center justify-center rounded-md bg-gray-800 p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800 focus:outline-none transition-all duration-200">
                        <span class="absolute -inset-0.5"></span>
                        <span class="sr-only">Open main menu</span>
                        <svg x-show="!mobileMenuOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <svg x-show="mobileMenuOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <!-- Mobile menu -->
                    <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute top-16 left-0 right-0 z-50 bg-gray-800 md:hidden">
                        <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                            <x-my-nav-link class="block" href="/" :current="request()->is('/')">Home</x-my-nav-link>
                            <x-my-nav-link class="block" href="/posts" :current="request()->is('posts')">Blog</x-my-nav-link>
                            <x-my-nav-link class="block" href="/about" :current="request()->is('about')">About</x-my-nav-link>
                            <x-my-nav-link class="block" href="/contact" :current="request()->is('contact')">Contact</x-my-nav-link>
                        </div>
                        <div class="border-t border-gray-700 pt-4 pb-3">
                            @if (Auth::check())
                                <div class="flex items-center px-5">
                                    <div class="shrink-0">
                                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('img/default-avatar.png') }}"
                                            alt="{{ Auth::user()->name }}" class="size-10 rounded-full" />
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-base/5 font-medium text-white">{{ Auth::user()->name }}</div>
                                        <div class="text-sm font-medium text-gray-400">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>
                                <div class="mt-3 space-y-1 px-2">
                                    <a href="/profile"
                                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">Your
                                        Profile</a>
                                    <a href="/dashboard"
                                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">Settings</a>
                                    <form method="POST" action="/logout">
                                        @csrf
                                        <button type="submit"
                                            class="block w-full text-left rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200 cursor-pointer">Log
                                            out</button>
                                </div>
                            @else
                                <div class="mt-3 space-y-1 px-2">
                                    <a href="/login"
                                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">Login
                                    </a>
                                    <a href="/register"
                                        class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white transition-colors duration-200">Register
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
