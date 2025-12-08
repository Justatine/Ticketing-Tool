<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'image' => $this->image,
            'assignee_id' => $this->assignee_id,
            'reporter_id' => $this->reporter_id,
            'reporter_name' => $this->reporter_name,
            'reporter_email' => $this->reporter_email,
            'assignee_email' => $this->assignee_email,
            'category' => $this->category,
            'classification' => $this->classification,
            'service_type' => $this->service_type,
            'severity' => $this->severity,
            'reporter_department' => $this->reporter_department,
            'resolution' => $this->resolution,
            'assignee_team' => $this->assignee_team,
            'performance' => $this->performance,
            'sla' => $this->sla,
            'tat' => $this->tat,
            'total_tat' => $this->total_tat,
            'date_reported' => $this->date_reported ? Carbon::parse($this->date_reported)->toIso8601String() : null,
            'date_closed'   => $this->date_closed ? Carbon::parse($this->date_closed)->toIso8601String() : null,
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->toIso8601String() : null,
            'updated_at' => $this->updated_at ? Carbon::parse($this->updated_at)->toIso8601String() : null,
        ];
    }
}
