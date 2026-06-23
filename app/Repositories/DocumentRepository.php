<?php

namespace App\Repositories;

use App\Models\Document;
use App\Models\User;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DocumentRepository implements DocumentRepositoryInterface
{
    public function create(array $data): Document
    {
        return Document::create($data);
    }

    public function paginateForUser(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return $user->documents()
            ->with(['assignment.course'])
            ->withCount('fingerprints')
            ->withMax('similarityResults', 'similarity_percentage')
            ->withMax('repositorySimilarityResults', 'similarity_percentage')
            ->latest('uploaded_at')
            ->paginate($perPage);
    }
}
