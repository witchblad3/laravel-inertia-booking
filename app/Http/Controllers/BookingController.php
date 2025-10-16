<?php

namespace App\Http\Controllers;

use App\Http\Requests\Booking\StoreBookingRequest;
use App\Services\Booking\Actions\StoreBookingAction;
use App\Services\Booking\Dto\StoreBookingDto;
use Illuminate\Http\RedirectResponse;

class BookingController extends Controller
{
    /**
     * @param StoreBookingRequest $request
     * @param StoreBookingAction $action
     * @return RedirectResponse
     */
    public function store(
        StoreBookingRequest $request,
        StoreBookingAction $action
    ): RedirectResponse
    {
        $dto = StoreBookingDto::fromRequest($request);
        $action->run($dto);

        return redirect()
            ->route('services.index')
            ->with('status', 'Бронь успешно создана!');
    }
}
