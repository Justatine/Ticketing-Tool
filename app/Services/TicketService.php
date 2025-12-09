<?php

namespace App\Services;

use App\Enums\DepartmentEnum;
use App\Enums\RoleEnum;
use App\Enums\TicketCategoryEnum;
use App\Enums\TicketClassificationEnum;
use App\Enums\TicketPerformanceEnum;
use App\Enums\TicketServiceTypeEnum;
use App\Enums\TicketSeverityEnum;
use App\Enums\TicketStatusEnum;
use App\Models\Tickets;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TicketService
{
    /**
     * Store a new user.
     */
    public function store(array $data): Tickets
    {
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $data['image'] = $data['image']->store('tickets', 'public');
        }

        $reporter = User::find($data['reporter_id']);
        $assignee = User::find($data['assignee_id']);


        if ($data['reporter_id'] == 4) {
            $data['reporter_name'] = $data['reporter_name'] ?? 'Public User';
            $data['reporter_email'] = $data['reporter_email'] ?? null;
            $data['reporter_department'] = $data['reporter_department'] ?? 'Public';
        } else {
            $data['reporter_name'] = $reporter?->name;
            $data['reporter_email'] = $reporter?->email;
            $data['reporter_department'] = $reporter?->department;
        }

        $data['assignee_email'] = $assignee?->email;
        $data['assignee_team'] = $assignee?->team;

        $data['status'] = 'NEW';
        $data['date_reported'] = $data['date_reported'] ?? Carbon::now();
        $data['performance'] = 'ONGOING';
        $data['sla'] = 0.80;
        $data['tat'] = 0.00;
        $data['total_tat'] = 0.00;
        $data['resolution'] = null;
        $data['date_closed'] = null;

        $ticket = Tickets::create($data);

        // event(new TicketCreated($ticket));

        return $ticket->fresh(['reporter', 'assignee']);
    }

    /**
     * Update an existing user.
     */
    public function update(Tickets $ticket, array $data): Tickets
    {
        $data['assignee_email'] = User::find($data['assignee_id'])?->email;
        $data['assignee_team'] = User::find($data['assignee_id'])?->team;

        if (isset($data['status']) && $data['status'] === TicketStatusEnum::CLOSED->value) {
            $data['date_closed'] = Carbon::now();

            $dateReported = Carbon::parse($ticket->date_reported);
            $dateClosed = Carbon::parse($data['date_closed']);

            $tatHours = $dateReported->diffInMinutes($dateClosed) / 60;
            $data['tat'] = round($tatHours, 2);
            $data['total_tat'] = round($tatHours, 2);

            // Calculate SLA - assuming 4 hour target
            $targetHours = 4;
            if ($tatHours <= $targetHours) {
                $data['sla'] = 1.00;
                $data['performance'] = TicketPerformanceEnum::PASS->value;
            } else {
                $data['sla'] = 0.00;
                $data['performance'] = TicketPerformanceEnum::FAIL->value;
            }

            // Calculate SLA as percentage of target
            $data['sla'] = min(1.00, $targetHours / $tatHours);
        }
        $ticket->update($data);
        return $ticket->fresh();
    }

    /**
     * Delete a user.
     */
    public function destroy(Tickets $user): void
    {
        $user->delete();
    }

    public function getTicketFormOptions(): object
    {
        return (object) [
            'categories' => $this->mapEnumToOptions(TicketCategoryEnum::cases()),
            'classifications' => $this->mapEnumToOptions(TicketClassificationEnum::cases()),
            'service_types' => $this->mapEnumToOptions(TicketServiceTypeEnum::cases()),
            'severities' => $this->mapEnumToOptions(TicketSeverityEnum::cases()),
            'departments' => $this->mapEnumToOptions(DepartmentEnum::cases()),
        ];
    }

    private function mapEnumToOptions(array $cases): array
    {
        return collect($cases)->map(fn($val) => [
            'value' => $val->value,
            'label' => $val->label(),
        ])->toArray();
    }

    /**
     * Get all user form options for dropdowns.
     */
    public function getTicketCardData(): array
    {
        $user_id = Auth::id();

        return [
            'total_open_new' => Tickets::whereIn('status', [
                    TicketStatusEnum::NEW->value,
                    TicketStatusEnum::OPEN->value
                ])
                ->where(function ($query) use ($user_id) {
                    $query->where('assignee_id', $user_id)
                        ->orWhere('reporter_id', $user_id);
                })
                ->count(),

            'total_inprog' => Tickets::where('status', TicketStatusEnum::INPROG->value)
                ->where(function ($query) use ($user_id) {
                    $query->where('assignee_id', $user_id)
                        ->orWhere('reporter_id', $user_id);
                })
                ->count(),

            'total_closed' => Tickets::where('status', TicketStatusEnum::CLOSED->value)
                ->where(function ($query) use ($user_id) {
                    $query->where('assignee_id', $user_id)
                        ->orWhere('reporter_id', $user_id);
                })
                ->count(),

            // 'total_unresolved' => Tickets::where('status', '!=', TicketStatusEnum::CLOSED)
            //     ->whereNull('date_closed')
            //     ->where(function ($query) use ($user_id) {
            //         $query->where('assignee_id', $user_id)
            //               ->orWhere('reporter_id', $user_id);
            //     })
            //     ->count(),

            'total_pending' => Tickets::where('status', TicketStatusEnum::PENDING->value)
                ->where(function ($query) use ($user_id) {
                    $query->where('assignee_id', $user_id)
                        ->orWhere('reporter_id', $user_id);
                })
                ->count(),

            'total_failed_unresolved' => Tickets::whereNotNull('date_closed')
                ->whereRaw('date_closed > DATE_ADD(date_reported, INTERVAL 3 HOUR)')
                ->where(function ($query) use ($user_id) {
                    $query->where('assignee_id', $user_id)
                        ->orWhere('reporter_id', $user_id);
                })
                ->count(),

            'total_voided' => Tickets::where('status', TicketStatusEnum::VOID->value)
                ->where(function ($query) use ($user_id) {
                    $query->where('assignee_id', $user_id)
                        ->orWhere('reporter_id', $user_id);
                })
                ->count(),
        ];
    }

    /**
     * Get all assignees for dropdown.
     */
    public function getTickets(Request $request): array
    {
        $user_id = Auth::id();

        $query = Tickets::with(['assignee', 'reporter'])
            ->where(function ($q) use ($user_id) {
                $q->where('assignee_id', $user_id)
                ->orWhere('reporter_id', $user_id);
            });

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('id', $request->search)
                ->orWhere('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->type !== null) {

            // Assigned to me
            if ($request->type === '0') {
                $query->where('assignee_id', $user_id);
            }

            // Created by me
            if ($request->type === '1') {
                $query->where('reporter_id', $user_id);
            }
        }

        return $query
            ->orderByRaw("CASE WHEN status != ? THEN 0 ELSE 1 END", [
                TicketStatusEnum::CLOSED->value
            ])
            ->orderByRaw("FIELD(severity, ?, ?, ?, ?)",
            [
                TicketSeverityEnum::CRITICAL->value,
                TicketSeverityEnum::HIGH->value,
                TicketSeverityEnum::NORMAL->value,
                TicketSeverityEnum::LOW->value
            ])
            ->latest()
            ->paginate(6)
            ->withQueryString()
            ->toArray();
    }

    /**
     * Get all assignees for dropdown.
     */
    public function getTicketAssignees(): array
    {
        $userID = Auth::id();

        return User::where('role', '<>', RoleEnum::SA->value)
            ->where('id','<>',$userID)
            ->select('id','name')
            ->orderBy('name')
            ->get()
            ->map(fn($x) => [
                'value' => $x->id,
                'label' => $x->name,
            ])
            ->toArray();
    }

    /**
     * Get all regions for dropdown.
     */
    public function getStatus(): array
    {
        return collect(TicketStatusEnum::cases())->map(fn($val) => [
            'value' => $val->value,
            'label' => $val->label(),
        ])->toArray();
    }

    /**
     * Get all regions for dropdown.
     */
    public function getCategories(): array
    {
        return collect(TicketCategoryEnum::cases())->map(fn($val) => [
            'value' => $val->value,
            'label' => $val->label(),
        ])->toArray();
    }

    /**
     * Get all classifications for dropdown.
     */
    public function getClassifications(): array
    {
        return collect(TicketClassificationEnum::cases())->map(fn($val) => [
            'value' => $val->value,
            'label' => $val->label(),
        ])->toArray();
    }

    /**
     * Get all regions for dropdown.
     */
    public function getServiceTypes(): array
    {
        return collect(TicketServiceTypeEnum::cases())->map(fn($val) => [
            'value' => $val->value,
            'label' => $val->label(),
        ])->toArray();
    }

    public function getTicketSeverity(): array
    {
        return collect(TicketSeverityEnum::cases())->map(fn($val) => [
            'value' => $val->value,
            'label' => $val->label(),
        ])->toArray();
    }
}
