<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xs sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        {{-- <h3 class="text-lg font-semibold">{{ __("You're logged in!") }}</h3> --}}
                        <x-posts.table :posts="$posts" />
                    </div>

                    {{-- <div class="space-y-2">
                        <div class="flex items-center">
                            <span class="font-medium text-gray-700 w-32">{{ __('Name:') }}</span>
                            <span class="text-gray-900">{{ Auth::user()->name }}</span>
                        </div>

                        <div class="flex items-center">
                            <span class="font-medium text-gray-700 w-32">{{ __('Username:') }}</span>
                            <span class="text-gray-900">{{ Auth::user()->username }}</span>
                        </div>

                        <div class="flex items-center">
                            <span class="font-medium text-gray-700 w-32">{{ __('Email:') }}</span>
                            <span class="text-gray-900">{{ Auth::user()->email }}</span>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
