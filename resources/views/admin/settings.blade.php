@include('components.head')

<body class="bg-white dark:bg-zinc-950 text-zinc-900 dark:text-white">

    @include('components.sidebar')

    <div class="p-4 sm:ml-64">

        <div class="p-4 mt-14">

            <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">
                Feeder Settings
            </h1>

            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
                Manage operational thresholds, modes, and feeding schedules.
            </p>

            @if (session('error'))
                <div class="p-4 mb-4 text-sm text-red-400 bg-red-950 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-400 bg-emerald-950 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-900 text-red-300 rounded-lg">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Tabs -->
        <div class="mb-6 border-b border-zinc-200 dark:border-zinc-800">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" role="tablist">

                <li class="mr-2" role="presentation">
                    <button
                        class="tab-btn inline-block p-4 border-b-2 rounded-t-lg transition-colors
                               text-zinc-600 dark:text-zinc-400 border-transparent
                               hover:text-blue-600 dark:hover:text-blue-400"
                        data-target="schedule"
                        type="button" role="tab">
                        Scheduled Mode
                    </button>
                </li>

                <li class="mr-2" role="presentation">
                    <button
                        class="tab-btn inline-block p-4 border-b-2 rounded-t-lg transition-colors
                               text-zinc-600 dark:text-zinc-400 border-transparent
                               hover:text-blue-600 dark:hover:text-blue-400"
                        data-target="auto"
                        type="button" role="tab">
                        Auto-Refill Mode
                    </button>
                </li>

            </ul>
        </div>

        <!-- TAB CONTENT -->
        <div id="settings-tab-content">

            <!-- SCHEDULE TAB -->
            <div class="hidden p-6 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl"
                id="schedule" role="tabpanel">

                <form action="{{ route('addSettings') }}" method="POST" class="max-w-2xl">
                    @csrf

                    <div class="flex items-center justify-between mb-6 pb-6 border-b border-zinc-200 dark:border-zinc-800">
                        <div>
                            <h3 class="text-lg font-medium text-zinc-900 dark:text-white">
                                Enable Feeding Schedule
                            </h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">
                                Trigger motor rotation at a specific hour.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                        <div>
                            <label class="block mb-2 text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                Daily Feeding Time
                            </label>
                            <input
                                type="time"
                                name="scheduled_time"
                                value="{{ $setting && $setting->schedule_enabled ? $setting->scheduled_time : '' }}"
                                class="bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700
                                       text-zinc-900 dark:text-white text-sm rounded-xl block w-full p-3
                                       focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block mb-2 text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                Level Threshold (%)
                            </label>
                            <input
                                type="number"
                                name="schedule_threshold"
                                min="0" max="100"
                                placeholder="40"
                                value="{{ $setting && $setting->schedule_enabled ? $setting->schedule_threshold : '' }}"
                                class="bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700
                                       text-zinc-900 dark:text-white text-sm rounded-xl block w-full p-3">
                            <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                                Only dispenses if food level is below this %.
                            </p>
                        </div>

                    </div>

                    <input type="hidden" name="schedule_enabled" value="1">
                    <input type="hidden" name="auto_enabled" value="0">

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm px-6 py-3">
                            {{ $setting && $setting->schedule_enabled ? 'Update Scheduled Settings' : 'Save Scheduled Settings' }}
                        </button>
                    </div>

                </form>
            </div>

            <!-- AUTO TAB -->
            <div class="hidden p-6 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl"
                id="auto" role="tabpanel">

                <form action="{{ route('addSettings') }}" method="POST" class="max-w-2xl">
                    @csrf

                    <div class="flex items-center justify-between mb-6 pb-6 border-b border-zinc-200 dark:border-zinc-800">
                        <div>
                            <h3 class="text-lg font-medium text-zinc-900 dark:text-white">
                                Enable Autonomous Refill
                            </h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">
                                Runs dispenser when container is low.
                            </p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Minimum Level Trigger (%)
                        </label>
                        <input
                            type="number"
                            name="low_level_threshold"
                            min="0" max="100"
                            placeholder="15"
                            value="{{ $setting && $setting->auto_enabled ? $setting->low_level_threshold : '' }}"
                            class="bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700
                                   text-zinc-900 dark:text-white text-sm rounded-xl block w-full p-3">
                        <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                            Auto-activates below this level.
                        </p>
                    </div>

                    <input type="hidden" name="schedule_enabled" value="0">
                    <input type="hidden" name="auto_enabled" value="1">

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm px-6 py-3">
                            {{ $setting && $setting->auto_enabled ? 'Update Auto Settings' : 'Save Auto Settings' }}
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script>
        const activeTab = "{{ $activeTab }}";

        const tabs = document.querySelectorAll('.tab-btn');
        const panels = document.querySelectorAll('#settings-tab-content > div');

        function activateTab(targetId) {
            tabs.forEach(btn => {
                const isActive = btn.dataset.target === targetId;
                btn.classList.toggle('border-blue-600', isActive);
                btn.classList.toggle('text-blue-600', isActive);
                btn.classList.toggle('dark:text-blue-400', isActive);
                btn.classList.toggle('border-transparent', !isActive);
            });

            panels.forEach(panel => {
                panel.classList.toggle('hidden', panel.id !== targetId);
            });
        }

        // Set initial tab from server
        activateTab(activeTab);

        // Wire up clicks
        tabs.forEach(btn => {
            btn.addEventListener('click', () => activateTab(btn.dataset.target));
        });
    </script>

</body>
</html>