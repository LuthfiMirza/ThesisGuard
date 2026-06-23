<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Upload Dokumen') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('student.documents.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Judul Dokumen" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="assignment_id" value="Tugas (Opsional)" />
                        <select id="assignment_id" name="assignment_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Tanpa tugas</option>
                            @foreach ($assignments as $assignment)
                                <option value="{{ $assignment->id }}" @selected(old('assignment_id') == $assignment->id)>{{ $assignment->course->code }} - {{ $assignment->title }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('assignment_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="document" value="File PDF/DOCX (maks. 10 MB)" />
                        <input id="document" name="document" type="file" accept=".pdf,.docx" required class="mt-1 block w-full rounded-md border border-gray-300 p-2 text-sm" />
                        <x-input-error :messages="$errors->get('document')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Catatan (Opsional)" />
                        <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('student.documents.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
                        <x-primary-button>Upload</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
