<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="p-4 rounded-xl shadow text-center bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-sm text-gray-600 dark:text-gray-400">Total Events</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ \App\Models\Event::count() }}
            </div>
        </div>

        <div class="p-4 rounded-xl shadow text-center bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-sm text-gray-600 dark:text-gray-400">Total Attendance</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ \App\Models\Attendance::count() }}
            </div>
        </div>

        <div class="p-4 rounded-xl shadow text-center bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-sm text-gray-600 dark:text-gray-400">Members</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ \App\Models\Member::count() }}
            </div>
        </div>

        <div class="p-4 rounded-xl shadow text-center bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800">
            <div class="text-sm text-gray-600 dark:text-gray-400">Multi-Day Series</div>
            <div class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ \App\Models\Event::whereNotNull('series_id')->distinct('series_id')->count('series_id') }}
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-4"
         x-data="attendanceChart({
            url: '{{ route('admin.reports.charts.attendance') }}',
         })"
         x-init="init()"
         wire:ignore>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Attendance History</h2>

            <select class="text-sm rounded border-gray-300 dark:border-gray-700 dark:bg-gray-950 dark:text-white"
                    x-model="range"
                    @change="reload()">
                <option value="7d">7 days</option>
                <option value="30d">30 days</option>
                <option value="12m">12 months</option>
            </select>
        </div>

        <div class="relative h-[320px]">
            <canvas x-ref="canvas"></canvas>
        </div>
    </div>

    @push('scripts')
    <script type="module">
        import Chart from 'chart.js/auto';

        window.attendanceChart = ({ url }) => ({
            chart: null,
            range: '30d',

            async init() {
                const { labels, values } = await this.fetchData();

                this.chart = new Chart(this.$refs.canvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Attendance',
                            data: values,
                            tension: 0.35,
                            fill: false,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                            },
                        },
                    }
                });
            },

            async reload() {
                const { labels, values } = await this.fetchData();

                this.chart.data.labels = labels;
                this.chart.data.datasets[0].data = values;
                this.chart.update();
            },

            async fetchData() {
                const response = await fetch(`${url}?range=${this.range}`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch chart data');
                }

                return await response.json();
            }
        });
    </script>
    @endpush
</x-filament-panels::page>
