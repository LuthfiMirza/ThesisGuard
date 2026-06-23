<?php

namespace App\Services;

use App\Enums\DocumentStatus;
use App\Jobs\ProcessDocumentSimilarityJob;
use App\Models\Document;
use App\Models\User;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DocumentUploadService
{
    public function __construct(private readonly DocumentRepositoryInterface $documents) {}

    /** @param array{title:string, assignment_id?:int|null, notes?:string|null} $payload */
    public function upload(User $user, UploadedFile $file, array $payload): Document
    {
        $disk = config('filesystems.default', 'public');
        $extension = strtolower($file->getClientOriginalExtension());
        $storedFilename = Str::uuid()->toString().'.'.$extension;
        $directory = 'documents/'.$user->id.'/'.now()->format('Y/m');
        $path = $file->storeAs($directory, $storedFilename, $disk);

        try {
            $document = $this->documents->create([
                'user_id' => $user->id,
                'assignment_id' => $payload['assignment_id'] ?? null,
                'title' => $payload['title'],
                'original_filename' => $file->getClientOriginalName(),
                'stored_filename' => $storedFilename,
                'storage_disk' => $disk,
                'storage_path' => $path,
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'extension' => $extension,
                'size_bytes' => $file->getSize(),
                'sha256_hash' => hash_file('sha256', $file->getRealPath()),
                'status' => DocumentStatus::Uploaded,
                'notes' => $payload['notes'] ?? null,
                'uploaded_at' => now(),
            ]);

            ProcessDocumentSimilarityJob::dispatch($document->id);

            return $document;
        } catch (Throwable $exception) {
            Storage::disk($disk)->delete($path);

            throw $exception;
        }
    }
}
