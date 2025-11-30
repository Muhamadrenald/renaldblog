<x-layout :title="$title">
      <!-- Your content -->
      <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Welcome to my Home Page</h2>
        <p class="text-gray-600">This is your main home page content area. The navigation has been updated with smooth animations and the notification bell has been removed.</p>
      </div>

      <div class="flex mt-4">
        @for ($i = 1; $i <= 10; $i++)
            @if ($i % 2 !== 0)

            <div class="w-8 h-8 bg-teal-500 text-white p-0 me-1 text-xs grid place-items-center">{{ $i }}</div>
            @endif

        @endfor
      </div>
</x-layout>
