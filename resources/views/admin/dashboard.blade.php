@include('components.head')

<body>
    @include('components.sidebar')
    <div class="p-4 sm:ml-64 dark:bg-zinc-950">
        <div class="header">
            {{-- inside container --}}
            <div class="p-4 mt-14 ">
                <div>
                    <h1 class="text-gray-700 dark:text-white font-bold text-4xl my-4">Dashboard</h1>
                    <h2 class="text-gray-700 dark:text-white text-lg">Analytics</h2>
                </div>
            </div>
            {{-- top 3 boxs --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 mb-10">

                <!-- Current Feed Level -->
                <div
                    class="flex items-center justify-center h-40 w-full rounded-2xl bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <div class="bg-yellow-100 rounded-2xl my-4 mx-4">

                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-2xl text-gray-700 dark:text-white">Current Feed Level</p>
                        <p id="card-level" class="text-2xl text-gray-700 dark:text-white">
                            {{ number_format($latestLog?->feed_level ?? 0, 1) }}%
                        </p>
                    </div>
                </div>

                <!-- Last Dispense Time -->
                <div
                    class="flex items-center justify-center h-40 w-full rounded-2xl bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <div class="bg-green-100 rounded-2xl my-4 mx-4">

                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-2xl text-gray-700 dark:text-white">Last Dispense Time</p>
                        <p id="card-last-dispensed" class="text-2xl text-gray-700 dark:text-white">
                            {{ $lastDispensed ? $lastDispensed->created_at->format('D, g:i A') : 'Never' }}
                        </p>
                    </div>
                </div>

                <!-- System Status -->
                <div
                    class="flex items-center justify-center h-40 w-full rounded-2xl bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800">
                    <div class="flex flex-col items-center gap-3">
                        <p class="text-2xl text-gray-700 dark:text-white">System Status</p>
                        <div class="flex items-center gap-2">
                            <div id="status-dot" class="w-3 h-3 rounded-full bg-zinc-400"></div>
                            <span id="status-text" class="text-sm font-medium text-zinc-500 dark:text-zinc-400">
                                Checking...
                            </span>
                        </div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Last seen: <span id="last-seen">--</span>
                        </p>
                    </div>
                </div>

            </div>

            <script>
                async function refreshStatus() {
                    try {
                        const res = await fetch('/api/status', {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        if (!res.ok) {
                            console.error('Status fetch failed:', res.status, await res.text());
                            document.getElementById('status-text').textContent = '✕ Error ' + res.status;
                            return;
                        }

                        const data = await res.json();
                        console.log('Status data:', data); // check browser console

                        // Status dot and text
                        const dot = document.getElementById('status-dot');
                        const text = document.getElementById('status-text');
                        if (data.online) {
                            dot.className = 'w-3 h-3 rounded-full bg-emerald-500';
                            text.className = 'text-sm font-medium text-emerald-600 dark:text-emerald-400';
                            text.textContent = '✓ System Operational';
                        } else {
                            dot.className = 'w-3 h-3 rounded-full bg-red-500';
                            text.className = 'text-sm font-medium text-red-600 dark:text-red-400';
                            text.textContent = '✕ Feeder Offline';
                        }

                        document.getElementById('last-seen').textContent = data.last_seen ?? '--';
                        document.getElementById('card-last-dispensed').textContent = data.last_dispensed ?? 'Never';

                        if (data.level !== null && data.level !== undefined) {
                            document.getElementById('card-level').textContent = parseFloat(data.level).toFixed(1) + '%';
                        }

                    } catch (err) {
                        console.error('refreshStatus error:', err);
                        document.getElementById('status-text').textContent = '✕ Connection Error';
                    }
                }

                refreshStatus();
                setInterval(refreshStatus, 30000);
            </script>
            {{-- two containers --}}

            <div class="w-full bg-gray-50 dark:bg-zinc-700 rounded-full h-4 mb-4">
                <div class="h-4 rounded-full transition-all
                @if ($latestLog->feed_level <= 10) bg-red-500
                @elseif($latestLog->feed_level <= 40) bg-amber-500
                @else bg-emerald-500 @endif"
                    style="width: {{ $latestLog->feed_level }}%">
                </div>
            </div>

            <div class="flex justify-between text-xs text-zinc-500 dark:text-zinc-400">
                <span>Mode: <span
                        class="font-medium text-zinc-700 dark:text-zinc-300">{{ $latestLog->trigger_type }}</span></span>
                <span>Last updated: {{ $latestLog->created_at->diffForHumans() }}</span>
            </div>

            {{-- ── Analytics Section ───────────────────────────────────────── --}}


            {{-- Quick stats row --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 pt-5">

                <div class="p-4 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Today's Feeds</p>
                    <p class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $todayCount }}</p>
                </div>

                <div class="p-4 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Yesterday's Feeds</p>
                    <p class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $yesterdayCount }}</p>
                </div>

                <div class="p-4 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Avg Feed Level</p>
                    <p class="text-3xl font-bold text-zinc-900 dark:text-white">{{ number_format($avgLevel, 1) }}%
                    </p>
                </div>

                <div class="p-4 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Total Feeds (7d)</p>
                    <p class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $feedsPerDay->sum('count') }}</p>
                </div>

            </div>

            {{-- Charts row --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                {{-- Weekly trend --}}
                <div class="p-6 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-white mb-4">Weekly Feeding Trend</h3>
                    <canvas id="weeklyChart" height="200"></canvas>
                </div>

                {{-- Time distribution --}}
                <div class="p-6 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-white mb-4">Feeding Time Distribution
                    </h3>
                    <canvas id="timeChart" height="200"></canvas>
                </div>

            </div>

            {{-- Feed level tracker --}}
            <div class="p-6 bg-gray-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl mb-8">
                <h3 class="text-base font-semibold text-zinc-900 dark:text-white mb-4">Feed Level — Last 24 Hours
                </h3>
                <canvas id="levelChart" height="120"></canvas>
            </div>

            {{-- Load Chart.js --}}
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                // ── Weekly Trend ──────────────────────────────────────────────
                const weeklyData = @json($feedsPerDay);

                // Build last 7 days labels
                const weekLabels = [];
                const weekCounts = [];
                for (let i = 6; i >= 0; i--) {
                    const d = new Date();
                    d.setDate(d.getDate() - i);
                    const dateStr = d.toISOString().split('T')[0];
                    weekLabels.push(d.toLocaleDateString('en-US', {
                        weekday: 'short',
                        month: 'short',
                        day: 'numeric'
                    }));
                    const found = weeklyData.find(r => r.date === dateStr);
                    weekCounts.push(found ? found.count : 0);
                }

                new Chart(document.getElementById('weeklyChart'), {
                    type: 'bar',
                    data: {
                        labels: weekLabels,
                        datasets: [{
                            label: 'Feedings',
                            data: weekCounts,
                            backgroundColor: 'rgba(59, 130, 246, 0.6)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                },
                                grid: {
                                    color: 'rgba(150,150,150,0.1)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });

                // ── Time Distribution ─────────────────────────────────────────
                const timeData = @json($timeDistribution);

                // Build 24 hour labels
                const timeLabels = Array.from({
                    length: 24
                }, (_, i) => {
                    const suffix = i < 12 ? 'AM' : 'PM';
                    const hour = i % 12 === 0 ? 12 : i % 12;
                    return `${hour}${suffix}`;
                });
                const timeCounts = Array(24).fill(0);
                timeData.forEach(r => {
                    timeCounts[r.hour] = r.count;
                });

                new Chart(document.getElementById('timeChart'), {
                    type: 'bar',
                    data: {
                        labels: timeLabels,
                        datasets: [{
                            label: 'Feedings',
                            data: timeCounts,
                            backgroundColor: 'rgba(16, 185, 129, 0.6)',
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                },
                                grid: {
                                    color: 'rgba(150,150,150,0.1)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });

                // ── Feed Level Tracker ────────────────────────────────────────
                const levelData = @json($levelHistory);

                const levelLabels = levelData.map(r => {
                    const d = new Date(r.created_at);
                    return d.toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                });
                const levelValues = levelData.map(r => r.feed_level);

                new Chart(document.getElementById('levelChart'), {
                    type: 'line',
                    data: {
                        labels: levelLabels,
                        datasets: [{
                            label: 'Feed Level %',
                            data: levelValues,
                            borderColor: 'rgba(245, 158, 11, 1)',
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            borderWidth: 2,
                            pointRadius: 2,
                            fill: true,
                            tension: 0.4,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                min: 0,
                                max: 100,
                                ticks: {
                                    callback: val => val + '%'
                                },
                                grid: {
                                    color: 'rgba(150,150,150,0.1)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxTicksLimit: 12
                                }
                            }
                        }
                    }
                });
            </script>

            {{-- ── Predictions Section ─────────────────────────────────── --}}
            <h2 class="text-xl font-bold text-zinc-900 dark:text-white mb-6 mt-10">Predictions & Insights</h2>

            {{-- Insight cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                <div class="p-5 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Peak Eating Time</p>
                    <p id="pred-peak-hour" class="text-2xl font-bold text-zinc-900 dark:text-white">--</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Most activity detected at this hour</p>
                </div>

                <div class="p-5 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Avg Hours Between Feeds</p>
                    <p id="pred-avg-hours" class="text-2xl font-bold text-zinc-900 dark:text-white">--</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Based on last 7 days</p>
                </div>

                <div class="p-5 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Next Dispense In</p>
                    <p id="pred-next-dispense" class="text-2xl font-bold text-zinc-900 dark:text-white">--</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Estimated from usage pattern</p>
                </div>

            </div>

            {{-- Eating vs Inactive chart --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                <div class="p-6 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-white mb-1">Eating Activity by Hour</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4">
                        Detected when food level drops — shows when chickens are actively eating
                    </p>
                    <canvas id="eatingChart" height="200"></canvas>
                </div>

                <div class="p-6 bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 rounded-2xl">
                    <h3 class="text-base font-semibold text-zinc-900 dark:text-white mb-1">Inactive Hours</h3>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4">
                        Hours where food level stayed flat — chickens likely not present
                    </p>
                    <canvas id="inactiveChart" height="200"></canvas>
                </div>

            </div>

            <script>
                // ── Load predictions from API ─────────────────────────────────
                async function loadPredictions() {
                    try {
                        const res = await fetch('/api/analytics/predictions', {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();

                        // Update insight cards
                        document.getElementById('pred-peak-hour').textContent =
                            data.peak_eating_hour_label ?? '--';

                        document.getElementById('pred-avg-hours').textContent =
                            data.avg_hours_between_dispenses ?
                            data.avg_hours_between_dispenses + ' hrs' :
                            'Not enough data';

                        document.getElementById('pred-next-dispense').textContent =
                            data.hours_until_next_dispense !== null ?
                            data.hours_until_next_dispense + ' hrs' :
                            'Not enough data';

                        // ── Eating activity chart ──
                        const hourLabels = Array.from({
                            length: 24
                        }, (_, i) => {
                            const suffix = i < 12 ? 'AM' : 'PM';
                            const h = i % 12 === 0 ? 12 : i % 12;
                            return `${h}${suffix}`;
                        });

                        new Chart(document.getElementById('eatingChart'), {
                            type: 'bar',
                            data: {
                                labels: hourLabels,
                                datasets: [{
                                    label: 'Eating Activity',
                                    data: data.eating_hours,
                                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                                    borderColor: 'rgba(16, 185, 129, 1)',
                                    borderWidth: 1,
                                    borderRadius: 4,
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1
                                        },
                                        grid: {
                                            color: 'rgba(150,150,150,0.1)'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false
                                        }
                                    }
                                }
                            }
                        });

                        // ── Inactive hours chart ──
                        new Chart(document.getElementById('inactiveChart'), {
                            type: 'bar',
                            data: {
                                labels: hourLabels,
                                datasets: [{
                                    label: 'Inactive Hours',
                                    data: data.inactive_hours,
                                    backgroundColor: 'rgba(239, 68, 68, 0.4)',
                                    borderColor: 'rgba(239, 68, 68, 0.8)',
                                    borderWidth: 1,
                                    borderRadius: 4,
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1
                                        },
                                        grid: {
                                            color: 'rgba(150,150,150,0.1)'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false
                                        }
                                    }
                                }
                            }
                        });

                    } catch (err) {
                        console.error('Predictions error:', err);
                    }
                }

                loadPredictions();
            </script>

        </div>
    </div>
    </div>

</body>


</html>
