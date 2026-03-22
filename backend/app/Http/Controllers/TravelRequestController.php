<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TravelRequest;
use App\Services\TravelRequestService;
use App\Http\Resources\TravelRequestResource;
use App\Http\Requests\StoreTravelRequestRequest;
use App\Http\Requests\UpdateTravelRequestStatusRequest;
use App\Enums\TravelRequestStatus;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TravelRequestController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly TravelRequestService $service)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', TravelRequest::class);

        $filters = [
            'status' => $request->filled('status') ? $request->enum('status', TravelRequestStatus::class) : null,
            'destination' => $request->input('destination'),
            'period_start' => $request->input('period_start'),
            'period_end' => $request->input('period_end'),
        ];

        $travelRequests = TravelRequest::query()
            ->ownedBy($request->user())
            ->filter($filters)
            ->with(['user', 'approver'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return TravelRequestResource::collection($travelRequests);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTravelRequestRequest $request): TravelRequestResource
    {
        $travelRequest = $this->service->create($request->validated(), $request->user());

        $travelRequest->load(['user']);

        return new TravelRequestResource($travelRequest);
    }

    /**
     * Display the specified resource.
     */
    public function show(TravelRequest $travelRequest): TravelRequestResource
    {
        $this->authorize('view', $travelRequest);

        $travelRequest->load(['user', 'approver']);

        return new TravelRequestResource($travelRequest);
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(UpdateTravelRequestStatusRequest $request, TravelRequest $travelRequest): TravelRequestResource
    {
        $status = TravelRequestStatus::from($request->validated('status'));

        $updatedTravelRequest = $this->service->updateStatus($travelRequest, $status, $request->user());

        $updatedTravelRequest->load(['user', 'approver']);

        return new TravelRequestResource($updatedTravelRequest);
    }
}
