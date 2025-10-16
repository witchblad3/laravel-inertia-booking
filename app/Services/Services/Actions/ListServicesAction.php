<?php

namespace App\Services\Services\Actions;


use App\Repositories\Read\Services\ServiceReadRepositoryInterface;
use Illuminate\Support\Collection;

class ListServicesAction
{
    public function __construct(
        private ServiceReadRepositoryInterface $serviceReadRepository
    ) {}

    public function run(): Collection
    {
        return $this->serviceReadRepository->listWithVariants();
    }
}
