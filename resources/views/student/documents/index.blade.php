<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dokumen Saya') }}</h2>
            <a href="{{ route('student.documents.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Upload Dokumen</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead><tr class="text-left text-gray-500"><th class="py-3">Judul</th><th>File</th><th>Tugas</th><th>Similarity Tertinggi</th><th>Fingerprint</th><th>Status</th><th>Upload</th><th></th></tr></thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($documents as $document)
                        @php($highestSimilarity = max((float) ($document->similarity_results_max_similarity_percentage ?? 0), (float) ($document->repository_similarity_results_max_similarity_percentage ?? 0)))
                        <tr>
                            <td class="py-3 font-medium text-gray-900">{{ $document->title }}</td>
                            <td>{{ $document->original_filename }}</td>
                            <td>{{ $document->assignment?->title ?? '-' }}</td>
                            <td>{{ $highestSimilarity <= 0 ? '-' : number_format($highestSimilarity, 2).'%' }}</td>
                            <td>{{ number_format($document->fingerprints_count) }}</td>
                            <td>{{ str_replace('_', ' ', $document->status->value) }}</td>
                            <td>{{ $document->uploaded_at->format('d M Y H:i') }}</td>
                            <td><a href="{{ route('student.documents.show', $document) }}" class="font-medium text-indigo-600 hover:text-indigo-500">Laporan</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-6 text-center text-gray-500">Belum ada dokumen.</td></tr>
                    @endforelse
                    </tbody>
                </table>

                <div class="mt-6">{{ $documents->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
