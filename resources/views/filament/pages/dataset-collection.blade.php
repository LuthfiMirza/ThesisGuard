<x-filament-panels::page>
    @php($stats = $this->getStats())

    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Collected</p>
            <p class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">{{ number_format($stats['total_collected']) }}</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Downloaded</p>
            <p class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">{{ number_format($stats['total_downloaded']) }}</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Indexed</p>
            <p class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">{{ number_format($stats['total_indexed']) }}</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Failed</p>
            <p class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">{{ number_format($stats['total_failed']) }}</p>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <h3 class="text-base font-semibold text-gray-950 dark:text-white">Breakdown per Source</h3>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-gray-500 dark:text-gray-400">
                    <tr><th class="py-2">Source</th><th>Pending</th><th>Downloaded</th><th>Indexed</th><th>Failed</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($stats['by_source'] as $source => $rows)
                        @php($counts = $rows->pluck('total', 'status'))
                        <tr class="text-gray-950 dark:text-white">
                            <td class="py-2 font-medium">{{ $source }}</td>
                            <td>{{ number_format($counts['pending'] ?? 0) }}</td>
                            <td>{{ number_format($counts['downloaded'] ?? 0) }}</td>
                            <td>{{ number_format($counts['indexed'] ?? 0) }}</td>
                            <td>{{ number_format($counts['failed'] ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-gray-500 dark:text-gray-400">Belum ada dataset dikumpulkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <h3 class="text-base font-semibold text-gray-950 dark:text-white">20 Log Terbaru</h3>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="text-gray-500 dark:text-gray-400">
                    <tr><th class="py-2">Title</th><th>Source</th><th>Year</th><th>Status</th><th>Error</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($this->recentLogs() as $log)
                        <tr class="text-gray-950 dark:text-white">
                            <td class="max-w-md truncate py-2">{{ $log->title }}</td>
                            <td>{{ $log->source }}</td>
                            <td>{{ $log->year ?? '-' }}</td>
                            <td>{{ $log->status }}</td>
                            <td class="max-w-sm truncate text-red-600 dark:text-red-400">{{ $log->error_message }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-gray-500 dark:text-gray-400">Belum ada log.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
