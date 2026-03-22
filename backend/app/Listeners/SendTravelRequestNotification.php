<?php

namespace App\Listeners;

use App\Events\TravelRequestStatusUpdated;
use App\Notifications\TravelRequestStatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTravelRequestNotification implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(TravelRequestStatusUpdated $event): void
    {
        $travelRequest = $event->travelRequest;
        $user = $travelRequest->user;

        $user->notify(new TravelRequestStatusNotification($travelRequest));
    }
}
