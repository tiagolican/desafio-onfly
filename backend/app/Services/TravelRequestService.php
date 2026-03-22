<?php

namespace App\Services;

use App\Enums\TravelRequestStatus;
use App\Enums\UserRole;
use App\Events\TravelRequestStatusUpdated;
use App\Models\TravelRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TravelRequestService
{
    /**
     * Creates a new Travel Request.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data, User $user): TravelRequest
    {
        return DB::transaction(function () use ($data, $user) {
            $travelRequest = new TravelRequest();
            $travelRequest->fill([
                'destination' => $data['destination'],
                'departure_date' => $data['departure_date'],
                'return_date' => $data['return_date'],
            ]);

            $travelRequest->user_id = $user->id;
            $travelRequest->requester_name = $user->name;
            $travelRequest->status = TravelRequestStatus::REQUESTED;

            $travelRequest->save();

            return $travelRequest;
        });
    }

    /**
     * Updates the status of a Travel Request.
     *
     * @throws InvalidArgumentException
     */
    public function updateStatus(TravelRequest $travelRequest, TravelRequestStatus $newStatus, User $user): TravelRequest
    {
        $this->authorizeStatusUpdate($travelRequest, $newStatus, $user);

        if (!$travelRequest->status->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException("Cannot transition from {$travelRequest->status->value} to {$newStatus->value}.");
        }

        $travelRequest->status = $newStatus;

        if ($newStatus === TravelRequestStatus::APPROVED) {
            $travelRequest->approved_by_user_id = $user->id;
            $travelRequest->approved_at = now();
        }

        $travelRequest->save();

        event(new TravelRequestStatusUpdated($travelRequest));

        return $travelRequest;
    }

    /**
     * Validates if the user can perform the requested status update.
     * 
     * @throws InvalidArgumentException
     */
    private function authorizeStatusUpdate(TravelRequest $travelRequest, TravelRequestStatus $newStatus, User $user): void
    {
        if ($user->role === UserRole::ADMIN) {
            return;
        }

        if ($newStatus === TravelRequestStatus::APPROVED) {
            throw new InvalidArgumentException('Somente o administrador pode aprovar solicitações.');
        }

        if ($newStatus === TravelRequestStatus::CANCELED) {
            if ($travelRequest->user_id !== $user->id) {
                throw new InvalidArgumentException('Você só pode cancelar seus próprios pedidos.');
            }

            if ($travelRequest->status !== TravelRequestStatus::REQUESTED) {
                throw new InvalidArgumentException('Você só pode cancelar solicitações que ainda estejam em andamento.');
            }
        }
    }
}
