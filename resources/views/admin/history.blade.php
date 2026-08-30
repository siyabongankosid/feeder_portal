@include('components.head')

<body class="bg-white dark:bg-zinc-950 text-zinc-900 dark:text-white">

    @include('components.sidebar')

    <div class="p-4 sm:ml-64">
        <div class="p-4 mt-14">

            <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">
                Feeding History
            </h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                Complete log of all feeding events and food level readings.
            </p>

            {{-- Filter bar --}}
            <div class="flex flex-wrap gap-3 mt-6 mb-4">
                <a href="{{ route('history') }}"
                    class="px-4 py-2 text-sm rounded-xl border
                    {{ !request('type') ? 'bg-blue-600 text-white border-blue-600' : 'border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400' }}">
                    All
                </a>
                <a href="{{ route('history', ['type' => 'SCHEDULED']) }}"
                    class="px-4 py-2 text-sm rounded-xl border
                    {{ request('type') === 'SCHEDULED' ? 'bg-blue-600 text-white border-blue-600' : 'border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400' }}">
                    Scheduled
                </a>
                <a href="{{ route('history', ['type' => 'AUTO_REFILL']) }}"
                    class="px-4 py-2 text-sm rounded-xl border
                    {{ request('type') === 'AUTO_REFILL' ? 'bg-blue-600 text-white border-blue-600' : 'border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400' }}">
                    Auto Refill
                </a>
                <a href="{{ route('history', ['type' => 'LEVEL']) }}"
                    class="px-4 py-2 text-sm rounded-xl border
                    {{ request('type') === 'LEVEL' ? 'bg-blue-600 text-white border-blue-600' : 'border-zinc-300 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400' }}">
                    Level Readings
                </a>
            </div>

            {{-- Table --}}
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-zinc-200 dark:border-zinc-800">
                            <tr>
                                <th class="px-6 py-4 text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">#</th>
                                <th class="px-6 py-4 text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Trigger Type</th>
                                <th class="px-6 py-4 text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Feed Level</th>
                                <th class="px-6 py-4 text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Date & Time</th>
                                <th class="px-6 py-4 text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Time Ago</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse($feedingLogs as $log)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">

                                    {{-- ID --}}
                                    <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                        {{ $log->id }}
                                    </td>

                                    {{-- Trigger type badge --}}
                                    <td class="px-6 py-4">
                                        @if($log->trigger_type === 'SCHEDULED')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                                Scheduled
                                            </span>
                                        @elseif($log->trigger_type === 'AUTO_REFILL')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                                </svg>
                                                Auto Refill
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-medium bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75Z" />
                                                </svg>
                                                {{ $log->trigger_type }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Feed level --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-20 bg-zinc-200 dark:bg-zinc-700 rounded-full h-2">
                                                <div class="h-2 rounded-full
                                                    @if($log->feed_level_at_time <= 10) bg-red-500
                                                    @elseif($log->feed_level_at_time <= 40) bg-amber-500
                                                    @else bg-emerald-500 @endif"
                                                    style="width: {{ $log->feed_level_at_time }}%">
                                                </div>
                                            </div>
                                            <span class="text-zinc-700 dark:text-zinc-300 font-medium">
                                                {{ number_format($log->feed_level_at_time, 1) }}%
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Date & time --}}
                                    <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                        {{ $log->created_at->format('D, M d Y · g:i A') }}
                                    </td>

                                    {{-- Time ago --}}
                                    <td class="px-6 py-4 text-zinc-500 dark:text-zinc-500 text-xs">
                                        {{ $log->created_at->diffForHumans() }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center text-zinc-500 dark:text-zinc-400">
                                        No feeding logs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($feedingLogs->hasPages())
                    <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-800">
                        {{ $feedingLogs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

</body>
</html>