<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard Mahasiswa') }}</h2>
            <a href="{{ route('student.documents.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Upload Dokumen</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-6 md:grid-cols-3">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Total Dokumen</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalDocuments }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Status Sistem</p>
                    <p class="mt-2 text-lg font-semibold text-green-700">Pondasi Siap</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Analisis Winnowing</p>
                    <p class="mt-2 text-lg font-semibold text-green-700">Aktif</p>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-4">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Total Pemeriksaan</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($similaritySummary['total_checks']) }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Rata-rata Similarity</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($similaritySummary['average_similarity'], 2) }}%</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Similarity Tertinggi</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($similaritySummary['highest_similarity'], 2) }}%</p>
                </div>
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <p class="text-sm text-gray-500">Similarity Terendah</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($similaritySummary['lowest_similarity'], 2) }}%</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Dokumen Terbaru</h3>
                        <a href="{{ route('student.documents.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Lihat semua</a>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead><tr class="text-left text-gray-500"><th class="py-3">Judul</th><th>File</th><th>Similarity</th><th>Status</th><th>Upload</th><th></th></tr></thead>
                            <tbody class="divide-y divide-gray-100 text-gray-700">
                            @forelse ($latestDocuments as $document)
                                @php($highestSimilarity = max((float) ($document->similarity_results_max_similarity_percentage ?? 0), (float) ($document->repository_similarity_results_max_similarity_percentage ?? 0)))
                                <tr>
                                    <td class="py-3 font-medium text-gray-900">{{ $document->title }}</td>
                                    <td>{{ $document->original_filename }}</td>
                                    <td>{{ $highestSimilarity <= 0 ? '-' : number_format($highestSimilarity, 2).'%' }}</td>
                                    <td>{{ str_replace('_', ' ', $document->status->value) }}</td>
                                    <td>{{ $document->uploaded_at->format('d M Y H:i') }}</td>
                                    <td><a href="{{ route('student.documents.show', $document) }}" class="font-medium text-indigo-600 hover:text-indigo-500">Laporan</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-6 text-center text-gray-500">Belum ada dokumen.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
