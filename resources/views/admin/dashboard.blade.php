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

                <div
                    class="flex items-center justify-center h-40 w-full sm:w-full md:w-full lg:w-full rounded-2xl bg-gray-50 dark:bg-zinc-900">
                    <div class="bg-yellow-100 rounded-2xl my-4 mx-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-15 h-15 text-yellow-300 my-4 mx-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 2.994v2.25m10.5-2.25v2.25m-14.252 13.5V7.491a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v11.251m-18 0a2.25 2.25 0 0 0 2.25 2.25h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0v-7.5a2.25 2.25 0 0 1 2.25-2.25h13.5a2.25 2.25 0 0 1 2.25 2.25v7.5m-6.75-6h2.25m-9 2.25h4.5m.002-2.25h.005v.006H12v-.006Zm-.001 4.5h.006v.006h-.006v-.005Zm-2.25.001h.005v.006H9.75v-.006Zm-2.25 0h.005v.005h-.006v-.005Zm6.75-2.247h.005v.005h-.005v-.005Zm0 2.247h.006v.006h-.006v-.006Zm2.25-2.248h.006V15H16.5v-.005Z" />
                        </svg>

                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-2xl text-gray-700 dark:text-white">Current Feed Level</p>
                        <p class="text-2xl text-gray-700 dark:text-white">75%</p>
                    </div>
                </div>

                <div
                    class="flex items-center justify-center h-40 w-full sm:w-full md:w-full lg:w-full rounded-2xl bg-gray-50 dark:bg-zinc-900">
                    <div class="bg-green-100 rounded-2xl my-4 mx-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-15 h-15 text-green-400 my-4 mx-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                        </svg>

                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-2xl text-gray-700 dark:text-white">Last Dispense Time</p>
                        <p class="text-2xl text-gray-700 dark:text-white">Tue, 2:30 PM</p>
                    </div>
                </div>

                <div
                    class="flex items-center justify-center h-40 w-full sm:w-full md:w-full lg:w-full rounded-2xl bg-gray-50 dark:bg-zinc-900">
                    <div class="bg-red-100 rounded-2xl my-4 mx-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-15 h-15 text-red-500 my-4 mx-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>

                    </div>
                    <div class="flex flex-col items-center">
                        <p class="text-2xl text-gray-700 dark:text-white">System Status
                        </p>
                        <p class="text-2xl text-gray-700 dark:text-white">Operational</p>
                    </div>
                </div>
            </div>
            {{-- two containers --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 gap-6 mb-10">
                {{-- line chart container --}}

                <div
                    class="max-w-sm w-full bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-2xl shadow p-4 md:p-6">

                    <div class="flex justify-between mb-4 md:mb-6">
                        <div class="grid gap-4 grid-cols-2">
                            <div>
                                <h5 class="inline-flex items-center text-gray-600 dark:text-gray-400">Clicks
                                    <svg data-popover-target="clicks-info" data-popover-placement="bottom"
                                        class="w-4 h-4 text-gray-500 hover:text-gray-800 dark:hover:text-white cursor-pointer ms-1"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-width="2"
                                            d="M12 17h.01M12 13a2 2 0 1 0-2-2m2 2a2 2 0 0 1 2-2m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>

                                    <div data-popover id="clicks-info"
                                        class="absolute z-10 invisible opacity-0 transition-opacity bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg shadow p-3 w-72">
                                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Activity growth
                                        </h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Chart should show a growing
                                            trend.</p>
                                    </div>
                                </h5>

                                <p class="text-gray-900 dark:text-white text-2xl font-semibold">42.3k</p>
                            </div>

                            <div>
                                <h5 class="inline-flex items-center text-gray-600 dark:text-gray-400">CPC</h5>
                                <p class="text-gray-900 dark:text-white text-2xl font-semibold">$5.40</p>
                            </div>
                        </div>

                        <div>
                            <button data-dropdown-toggle="lastDaysdropdown"
                                class="inline-flex items-center text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 hover:bg-gray-200 dark:hover:bg-zinc-700 rounded-lg text-sm px-3 py-2">
                                Last week
                                <svg class="w-4 h-4 ms-1.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-width="2" d="m19 9-7 7-7-7" />
                                </svg>
                            </button>

                            <div id="lastDaysdropdown"
                                class="hidden z-10 bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg shadow w-44">
                                <ul class="p-2 text-sm text-gray-700 dark:text-gray-300">
                                    <li><a href="#"
                                            class="block p-2 hover:bg-gray-100 dark:hover:bg-zinc-700 rounded">Today</a>
                                    </li>
                                    <li><a href="#"
                                            class="block p-2 hover:bg-gray-100 dark:hover:bg-zinc-700 rounded">Last 7
                                            days</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div id="line-chart"></div>

                    <div class="border-t border-gray-200 dark:border-zinc-700 mt-4 pt-4">
                        <button
                            class="inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 rounded-lg text-sm px-3 py-2">
                            View full report
                        </button>
                    </div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
                <script>
                    // Get the CSS variable --color-brand and convert it to hex for ApexCharts
                    const getBrandColor = () => {
                        // Get the computed style of the document's root element
                        const computedStyle = getComputedStyle(document.documentElement);

                        // Get the value of the --color-brand CSS variable
                        return computedStyle.getPropertyValue('--color-fg-brand').trim() || "#1447E6";
                    };

                    const getBrandSecondaryColor = () => {
                        const computedStyle = getComputedStyle(document.documentElement);
                        return computedStyle.getPropertyValue('--color-fg-brand-subtle').trim() || "#1447E6";
                    };

                    const brandColor = getBrandColor();
                    const brandSecondaryColor = getBrandSecondaryColor();

                    const options = {
                        chart: {
                            height: "100%",
                            maxWidth: "100%",
                            type: "line",
                            fontFamily: "Inter, sans-serif",
                            dropShadow: {
                                enabled: false,
                            },
                            toolbar: {
                                show: false,
                            },
                        },
                        tooltip: {
                            enabled: true,
                            x: {
                                show: false,
                            },
                        },
                        dataLabels: {
                            enabled: false,
                        },
                        stroke: {
                            width: 6,
                        },
                        grid: {
                            show: true,
                            strokeDashArray: 4,
                            padding: {
                                left: 2,
                                right: 2,
                                top: -26
                            },
                        },
                        series: [{
                                name: "Clicks",
                                data: [6500, 6418, 6456, 6526, 6356, 6456],
                                color: brandColor,
                            },
                            {
                                name: "CPC",
                                data: [6456, 6356, 6526, 6332, 6418, 6500],
                                color: brandSecondaryColor,
                            },
                        ],
                        legend: {
                            show: false
                        },
                        stroke: {
                            curve: 'smooth'
                        },
                        xaxis: {
                            categories: ['01 Feb', '02 Feb', '03 Feb', '04 Feb', '05 Feb', '06 Feb', '07 Feb'],
                            labels: {
                                show: true,
                                style: {
                                    fontFamily: "Inter, sans-serif",
                                    cssClass: 'text-xs font-normal fill-body'
                                }
                            },
                            axisBorder: {
                                show: false,
                            },
                            axisTicks: {
                                show: false,
                            },
                        },
                        yaxis: {
                            show: false,
                        },
                    }

                    if (document.getElementById("line-chart") && typeof ApexCharts !== 'undefined') {
                        const chart = new ApexCharts(document.getElementById("line-chart"), options);
                        chart.render();
                    }
                </script>

                {{-- calendar container --}}

                <div
    class="max-w-sm w-full bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-2xl shadow p-4 md:p-6">

    <!-- Top section -->
    <div class="flex justify-between pb-4 mb-4 border-b border-gray-200 dark:border-zinc-700">

        <div class="flex items-center">

            <!-- Icon -->
            <div
                class="w-12 h-12 bg-gray-100 dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 flex items-center justify-center rounded-full me-3">

                <svg class="w-7 h-7 text-gray-600 dark:text-gray-300" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2"
                        d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Z" />
                </svg>
            </div>

            <div>
                <h5 class="text-2xl font-semibold text-gray-900 dark:text-white">3.4k</h5>
                <p class="text-sm text-gray-500 dark:text-gray-400">Leads generated per week</p>
            </div>

        </div>

        <!-- Percentage -->
        <div>
            <span
                class="inline-flex items-center bg-green-100 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 text-xs font-medium px-2 py-1 rounded">
                <svg class="w-4 h-4 me-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" d="M12 6v13m0-13 4 4m-4-4-4 4" />
                </svg>
                42.5%
            </span>
        </div>

    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2">
        <dl class="flex items-center">
            <dt class="text-sm text-gray-500 dark:text-gray-400 me-1">Money spent:</dt>
            <dd class="text-sm font-semibold text-gray-900 dark:text-white">$3,232</dd>
        </dl>

        <dl class="flex items-center justify-end">
            <dt class="text-sm text-gray-500 dark:text-gray-400 me-1">Conversion:</dt>
            <dd class="text-sm font-semibold text-gray-900 dark:text-white">1.2%</dd>
        </dl>
    </div>

    <!-- Chart -->
    <div id="column-chart"></div>

    <!-- Footer -->
    <div class="border-t border-gray-200 dark:border-zinc-700 mt-4 pt-4 md:pt-6 flex justify-between items-center">

        <!-- Dropdown -->
        <button id="dropdownLastDaysButton" data-dropdown-toggle="LastDaysdropdown"
            class="text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center"
            type="button">
            Last 7 days
            <svg class="w-4 h-4 ms-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-width="2" d="m19 9-7 7-7-7" />
            </svg>
        </button>

        <!-- Link -->
        <a href="#"
            class="inline-flex items-center text-blue-600 hover:text-blue-700 text-sm font-medium">
            Leads Report
            <svg class="w-4 h-4 ms-1.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
            </svg>
        </a>

    </div>

</div>
                <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
                <script>
                    // Get the CSS variable --color-brand and convert it to hex for ApexCharts
                    const getBrandColor = () => {
                        // Get the computed style of the document's root element
                        const computedStyle = getComputedStyle(document.documentElement);

                        // Get the value of the --color-brand CSS variable
                        return computedStyle.getPropertyValue('--color-fg-brand').trim() || "#1447E6";
                    };

                    const getBrandSecondaryColor = () => {
                        const computedStyle = getComputedStyle(document.documentElement);
                        return computedStyle.getPropertyValue('--color-fg-brand-subtle').trim() || "#1447E6";
                    };

                    const brandColor = getBrandColor();
                    const brandSecondaryColor = getBrandSecondaryColor();

                    const options = {
                        colors: [brandColor, brandSecondaryColor],
                        series: [{
                                name: "Organic",
                                color: brandColor,
                                data: [{
                                        x: "Mon",
                                        y: 231
                                    },
                                    {
                                        x: "Tue",
                                        y: 122
                                    },
                                    {
                                        x: "Wed",
                                        y: 63
                                    },
                                    {
                                        x: "Thu",
                                        y: 421
                                    },
                                    {
                                        x: "Fri",
                                        y: 122
                                    },
                                    {
                                        x: "Sat",
                                        y: 323
                                    },
                                    {
                                        x: "Sun",
                                        y: 111
                                    },
                                ],
                            },
                            {
                                name: "Social media",
                                color: brandSecondaryColor,
                                data: [{
                                        x: "Mon",
                                        y: 232
                                    },
                                    {
                                        x: "Tue",
                                        y: 113
                                    },
                                    {
                                        x: "Wed",
                                        y: 341
                                    },
                                    {
                                        x: "Thu",
                                        y: 224
                                    },
                                    {
                                        x: "Fri",
                                        y: 522
                                    },
                                    {
                                        x: "Sat",
                                        y: 411
                                    },
                                    {
                                        x: "Sun",
                                        y: 243
                                    },
                                ],
                            },
                        ],
                        chart: {
                            type: "bar",
                            height: "320px",
                            fontFamily: "Inter, sans-serif",
                            toolbar: {
                                show: false,
                            },
                        },
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: "70%",
                                borderRadiusApplication: "end",
                                borderRadius: 8,
                            },
                        },
                        tooltip: {
                            shared: true,
                            intersect: false,
                            style: {
                                fontFamily: "Inter, sans-serif",
                            },
                        },
                        states: {
                            hover: {
                                filter: {
                                    type: "darken",
                                    value: 1,
                                },
                            },
                        },
                        stroke: {
                            show: true,
                            width: 0,
                            colors: ["transparent"],
                        },
                        grid: {
                            show: false,
                            strokeDashArray: 4,
                            padding: {
                                left: 2,
                                right: 2,
                                top: -14
                            },
                        },
                        dataLabels: {
                            enabled: false,
                        },
                        legend: {
                            show: false,
                        },
                        xaxis: {
                            floating: false,
                            labels: {
                                show: true,
                                style: {
                                    fontFamily: "Inter, sans-serif",
                                    cssClass: 'text-xs font-normal fill-body'
                                }
                            },
                            axisBorder: {
                                show: false,
                            },
                            axisTicks: {
                                show: false,
                            },
                        },
                        yaxis: {
                            show: false,
                        },
                        fill: {
                            opacity: 1,
                        },
                    }

                    if (document.getElementById("column-chart") && typeof ApexCharts !== 'undefined') {
                        const chart = new ApexCharts(document.getElementById("column-chart"), options);
                        chart.render();
                    }
                </script>

            </div>
        </div>
    </div>

</body>


</html>
