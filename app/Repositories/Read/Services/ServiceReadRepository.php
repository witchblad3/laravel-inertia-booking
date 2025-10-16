<?php

namespace App\Repositories\Read\Services;

use App\Models\Service;

class ServiceReadRepository implements ServiceReadRepositoryInterface
{
    private function query()
    {
        return Service::query();
    }
    public function listWithVariants(): \Illuminate\Support\Collection {
        return $this->query()
            ->with(['variants:id,service_id,name,duration_minutes'])
            ->orderBy('name')
            ->get(['id','name','slug']);
    }

    public function getById(int $id, array $relations = []): ?Service {
        return $this->query()->with($relations)->find($id);
    }
}
