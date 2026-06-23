<x-filament-panels::page>
    @php($stats = $this->getStats())

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Repository Documents</p>
            <p class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">{{ number_format($stats['total_documents']) }}</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Fingerprints</p>
            <p class="mt-2 text-3xl font-bold text-gray-950 dark:text-white">{{ number_format($stats['total_fingerprints']) }}</p>
        </div>
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Indexing Terakhir</p>
            <p class="mt-2 text-lg font-semibold text-gray-950 dark:text-white">{{ $stats['last_indexed_at'] ? \Illuminate\Support\Carbon::parse($stats['last_indexed_at'])->format('d M Y H:i') : '-' }}</p>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <h3 class="text-base font-semibold text-gray-950 dark:text-white">Konfigurasi Dataset</h3>
        <dl class="mt-4 grid gap-4 text-sm md:grid-cols-2">
            <div><dt class="text-gray-500 dark:text-gray-400">Repository Path</dt><dd class="mt-1 font-mono text-gray-950 dark:text-white">{{ $stats['repository_path'] }}</dd></div>
            <div><dt class="text-gray-500 dark:text-gray-400">Dokumen Gagal Index</dt><dd class="mt-1 font-semibold text-gray-950 dark:text-white">{{ number_format($stats['failed_documents']) }}</dd></div>
        </dl>
        <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Letakkan file PDF/DOCX dataset penelitian di folder repository, lalu jalankan <code>php artisan sais:index-repository</code> atau tombol re-index.</p>
    </div>

    @if (count($logs) > 0)
        <div class="rounded-xl bg-gray-950 p-6 text-sm text-gray-100 shadow-sm">
            <h3 class="font-semibold">Progress Log</h3>
            <div class="mt-4 max-h-96 space-y-1 overflow-y-auto font-mono text-xs">
                @foreach ($logs as $log)
                    <div>{{ $log }}</div>
                @endforeach
            </div>
        </div>
    @endif
</x-filament-panels::page>
