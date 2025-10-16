<?php

namespace App\Http\Controllers;

use App\Http\Requests\Services\ShowServiceAvailabilityRequest;
use App\Services\Services\Actions\ListServicesAction;
use App\Services\Services\Actions\ShowServiceAvailabilityAction;
use App\Services\Services\Dto\ShowServiceAvailabilityDto;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function index(ListServicesAction $action)
    {
        $services = $action->run();
        return Inertia::render('Services/Index', ['services' => $services]);
    }

    public function show(
        ShowServiceAvailabilityRequest $request,
        ShowServiceAvailabilityAction $action
    ){
        $dto = ShowServiceAvailabilityDto::fromRequest($request);
        $payload = $action->run($dto);

        return Inertia::render('Services/Show', [
            'service' => $payload['service'],
            'slots' => $payload['slots'],
        ]);
    }
}
