<x-filament-panels::page>
    @php($run = $this->latestRun())

    @if (! $run)
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada data eksperimen. Jalankan <code>php artisan sais:run-experiment</code>.</p>
        </div>
    @else
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"><p class="text-sm text-gray-500">Similarity Rata-rata</p><p class="mt-2 text-3xl font-bold">{{ number_format($run->average_similarity, 2) }}%</p></div>
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"><p class="text-sm text-gray-500">Akurasi Rata-rata</p><p class="mt-2 text-3xl font-bold">{{ number_format($run->average_accuracy, 2) }}%</p></div>
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"><p class="text-sm text-gray-500">Waktu Indexing</p><p class="mt-2 text-3xl font-bold">{{ number_format($run->indexing_time_ms) }} ms</p></div>
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10"><p class="text-sm text-gray-500">Waktu Similarity</p><p class="mt-2 text-3xl font-bold">{{ number_format($run->similarity_time_ms) }} ms</p></div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h3 class="text-base font-semibold">Grafik Skenario Modifikasi</h3>
            <div class="mt-5 space-y-3">
                @foreach ($run->cases->groupBy('modification_percentage') as $percentage => $cases)
                    @php($score = round((float) $cases->avg('similarity_score'), 2))
                    <div>
                        <div class="flex justify-between text-sm"><span>Modifikasi {{ $percentage }}%</span><span>{{ number_format($score, 2) }}%</span></div>
                        <div class="mt-1 h-3 rounded-full bg-gray-100 dark:bg-gray-800"><div class="h-3 rounded-full bg-amber-500" style="width: {{ min(100, $score) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h3 class="text-base font-semibold">Hasil Eksperimen Terbaru: {{ $run->name }}</h3>
            <table class="mt-4 min-w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                <thead><tr class="text-left text-gray-500"><th class="py-2">Skenario</th><th>Similarity</th><th>Fingerprint</th><th>Match</th><th>Waktu</th><th>Akurasi</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                    @foreach ($run->cases as $case)
                        <tr><td class="py-2">{{ $case->scenario }}</td><td>{{ number_format($case->similarity_score, 2) }}%</td><td>{{ $case->source_fingerprints }} / {{ $case->target_fingerprints }}</td><td>{{ $case->matched_fingerprints }}</td><td>{{ $case->process_time_ms }} ms</td><td>{{ number_format($case->accuracy, 2) }}%</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <h3 class="text-base font-semibold">Export CSV</h3>
            <p class="mt-2 text-sm text-gray-500">Gunakan: <code>php artisan sais:export-experiment-csv {{ $run->id }}</code></p>
        </div>
    @endif
</x-filament-panels::page>
