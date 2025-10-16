<?php

namespace App\Repositories\Read\Services;

use App\Models\Service;

interface ServiceReadRepositoryInterface
{
    public function listWithVariants(): \Illuminate\Support\Collection;
    public function getById(int $id, array $relations = []): ?Service;
}
