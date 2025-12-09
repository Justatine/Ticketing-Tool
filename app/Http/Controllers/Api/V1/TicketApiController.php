<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tickets\StoreTicketRequest as TicketsStoreTicketRequest;
use App\Http\Resources\TicketCollection;
use App\Http\Resources\TicketResource;
use App\Models\Tickets;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketApiController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }
    /**
     * Display a listing of tickets
     */
    public function index(Request $request) : TicketCollection
    {
        $perPage = $request->integer('per_page', 15);
        $sortBy = $request->input('sort_by', 'date_reported');
        $sortOrder = $request->input('sort_order', 'desc');

        $tickets = Tickets::query()
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('severity'), fn($q) => $q->where('severity', $request->severity))
            ->when($request->filled('assignee_id'), fn($q) => $q->where('assignee_id', $request->assignee_id))
            ->when($request->filled('search'), fn($q) =>
                $q->where('title', 'like', "%{$request->search}%")
                ->orWhere('description', 'like', "%{$request->search}%")
            )
            ->latest('date_reported')
            ->orderBy($sortBy, $sortOrder)
            ->paginate($perPage);

        return new TicketCollection($tickets);
    }


    /**
     * Store a newly created ticket
     */
    public function store(TicketsStoreTicketRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $ticket =  $this->ticketService->store($request->validated());

            DB::commit();

            return response()
                ->json([
                    "message" => "Ticket has been created successfully",
                    "data" => new TicketResource($ticket),
                    "success" => true,
                ])
                ->setStatusCode(201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to create ticket',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Display the specified ticket
     */
    public function show(Tickets $ticket): JsonResponse
    {
        try {
            return response()->json([
                'message' => 'Ticket retrieved successfully',
                'data'    => new TicketResource($ticket),
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to retrieve ticket',
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Update the specified ticket
     */
    public function update(TicketsStoreTicketRequest $request, Tickets $ticket): JsonResponse
    {
        try {
            DB::beginTransaction();

            $ticket->update($request->validated());

            $ticket =  $this->ticketService->update($ticket, $request->validated());

            DB::commit();

            return response()
                ->json([
                    "message" => "Ticket updated successfully",
                    "data" => new TicketResource($ticket)
                ])
                ->setStatusCode(201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to update ticket',
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ], 500);
        }
    }


    /**
     * Remove the specified ticket
     */
    public function destroy(Tickets $ticket): JsonResponse
    {
        try {
            DB::beginTransaction();

            $this->ticketService->destroy($ticket);

            DB::commit();

            return response()->json([
                'message' => 'Ticket deleted successfully'
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to delete ticket',
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ], 500);
        }
    }

    /**
     * Restore a soft-deleted ticket
     */
    public function restore(int $id): JsonResponse
    {
        $ticket = Tickets::withTrashed()->findOrFail($id);
        $ticket->restore();

        return response()->json([
            'message' => 'Ticket restored successfully',
            'data' => new TicketResource($ticket->load(['user', 'assignedTo'])),
        ]);
    }
}
