<?php

namespace App\Repositories\Contracts;

use App\Models\Document;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DocumentRepositoryInterface
{
    /** @param array<string, mixed> $data */
    public function create(array $data): Document;

    public function paginateForUser(User $user, int $perPage = 10): LengthAwarePaginator;
}
