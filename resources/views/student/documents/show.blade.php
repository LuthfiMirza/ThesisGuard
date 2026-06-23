@php
    $statusClasses = [
        'green' => 'bg-green-50 text-green-700 ring-green-600/20',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
        'red' => 'bg-red-50 text-red-700 ring-red-600/20',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Similarity</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $document->title }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('student.documents.export', $document) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Export PDF</a>
                <a href="{{ route('student.documents.index') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-300 hover:bg-gray-50">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 bg-white p-6 shadow-sm sm:rounded-lg">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Similarity Score Keseluruhan</p>
                            <p class="mt-2 text-5xl font-bold text-gray-900">{{ number_format($report['overall_score'], 2) }}%</p>
                        </div>
                        <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-sm font-semibold ring-1 ring-inset {{ $statusClasses[$report['status']['color']] }}">
                            {{ $report['status']['label'] }}
                        </span>
                    </div>
                    <p class="mt-4 text-sm text-gray-600">{{ $report['status']['description'] }}</p>
                </div>

                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h3 class="text-base font-semibold text-gray-900">Informasi Dokumen</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div><dt class="text-gray-500">File</dt><dd class="font-medium text-gray-900">{{ $document->original_filename }}</dd></div>
                        <div><dt class="text-gray-500">Tugas</dt><dd class="font-medium text-gray-900">{{ $document->assignment?->title ?? '-' }}</dd></div>
                        <div><dt class="text-gray-500">Status Analisis</dt><dd class="font-medium text-gray-900">{{ str_replace('_', ' ', $document->status->value) }}</dd></div>
                    </dl>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-4">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Total Fingerprint Dokumen</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($report['statistics']['total_fingerprints']) }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Fingerprint Cocok</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($report['statistics']['matched_fingerprints']) }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Persentase Similarity</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($report['statistics']['similarity_percentage'], 2) }}%</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Dokumen Pembanding</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($report['statistics']['compared_documents']) }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Dokumen Pembanding Skor Tertinggi</h3>
                            <p class="mt-1 text-sm text-gray-500">Diurutkan berdasarkan similarity percentage dari tabel similarity_results.</p>
                        </div>
                    </div>

                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                                <tr class="text-left text-gray-500"><th class="py-3">Dokumen</th><th>Mahasiswa</th><th>Similarity</th><th>Status</th><th>Fingerprint Cocok</th><th>Struktur Highlight</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($report['comparisons'] as $comparison)
                                <tr>
                                    <td class="py-3"><span class="font-medium text-gray-900">{{ $comparison['document']->title }}</span><br><span class="text-xs text-gray-500">{{ $comparison['document']->original_filename }}</span></td>
                                    <td>{{ $comparison['document']->user?->name ?? '-' }}</td>
                                    <td class="font-semibold text-gray-900">{{ number_format($comparison['statistics']['similarity_percentage'], 2) }}%</td>
                                    <td><span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$comparison['status']['color']] }}">{{ $comparison['status']['label'] }}</span></td>
                                    <td>{{ number_format($comparison['statistics']['matched_fingerprints']) }} / {{ number_format($comparison['statistics']['total_fingerprints']) }}</td>
                                    <td class="text-xs text-gray-500">{{ $comparison['matching_segments']->count() }} kandidat segmen</td>
                                </tr>
                                @if ($comparison['matching_segments']->count() > 0)
                                    <tr class="bg-amber-50/50">
                                        <td colspan="6" class="px-4 py-4">
                                            <div class="space-y-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Posisi dan cuplikan teks cocok</p>
                                                @foreach ($comparison['matching_segments']->take(3) as $segment)
                                                    <div class="rounded-lg bg-white p-3 text-xs ring-1 ring-amber-200">
                                                        <p class="font-medium text-gray-900">Hash {{ $segment['hash'] }} · Posisi mahasiswa {{ $segment['source_position'] }} · Posisi repository {{ $segment['compared_position'] }}</p>
                                                        <div class="mt-2 grid gap-2 md:grid-cols-2">
                                                            <p><span class="font-semibold text-gray-700">Mahasiswa:</span> <mark class="bg-yellow-200 px-1">{{ $segment['source_gram'] }}</mark> — {{ $segment['source_excerpt'] }}</p>
                                                            <p><span class="font-semibold text-gray-700">Repository:</span> <mark class="bg-yellow-200 px-1">{{ $segment['compared_gram'] }}</mark> — {{ $segment['compared_excerpt'] }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-gray-500">Belum ada dokumen pembanding atau analisis belum selesai.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Dataset Repository Akademik</h3>
                    <p class="mt-1 text-sm text-gray-500">Pembanding dari folder repository yang diindeks admin, bukan dokumen milik mahasiswa.</p>

                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                                <tr class="text-left text-gray-500"><th class="py-3">Dokumen Repository</th><th>Path</th><th>Similarity</th><th>Status</th><th>Fingerprint Cocok</th><th>Struktur Highlight</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($report['repository_comparisons'] as $comparison)
                                <tr>
                                    <td class="py-3"><span class="font-medium text-gray-900">{{ $comparison['document']->title }}</span><br><span class="text-xs text-gray-500">{{ $comparison['document']->original_filename }}</span></td>
                                    <td class="text-xs text-gray-500">{{ $comparison['document']->relative_path }}</td>
                                    <td class="font-semibold text-gray-900">{{ number_format($comparison['statistics']['similarity_percentage'], 2) }}%</td>
                                    <td><span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$comparison['status']['color']] }}">{{ $comparison['status']['label'] }}</span></td>
                                    <td>{{ number_format($comparison['statistics']['matched_fingerprints']) }} / {{ number_format($comparison['statistics']['total_fingerprints']) }}</td>
                                    <td class="text-xs text-gray-500">{{ $comparison['matching_segments']->count() }} kandidat segmen</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-gray-500">Belum ada dataset repository yang cocok atau repository belum diindeks.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
