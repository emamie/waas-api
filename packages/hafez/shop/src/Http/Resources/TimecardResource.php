<?php

namespace Hafez\Shop\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TimecardResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'staff_id' => $this->staff_id,
            'staff' => $this->whenLoaded('staff', function () {
                return $this->staff ? [
                    'id' => $this->staff->id,
                    'first_name' => $this->staff->first_name,
                    'last_name' => $this->staff->last_name,
                    'email' => $this->staff->email,
                ] : null;
            }),
            'clock_in_at' => $this->clock_in_at?->toISOString(),
            'clock_out_at' => $this->clock_out_at?->toISOString(),
            'break_duration' => $this->break_duration,
            'total_hours' => $this->total_hours ? (float) $this->total_hours : null,
            'status' => $this->status?->value,
            'status_title' => $this->status?->title_fa,
            'approved_by' => $this->approved_by,
            'approved_at' => $this->approved_at?->toISOString(),
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
