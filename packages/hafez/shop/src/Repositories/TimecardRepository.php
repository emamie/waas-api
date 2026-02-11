<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Timecard;
use Hafez\Shop\Repositories\Contracts\TimecardRepositoryInterface;
use Hafez\Shop\Enums\TimecardStatusEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class TimecardRepository implements TimecardRepositoryInterface
{
    public function getAllTimecards(Request $request): LengthAwarePaginator
    {
        $query = Timecard::query()->with('staff');
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }
        if ($request->filled('status')) {
            $s = TimecardStatusEnum::coerce($request->status);
            if ($s) {
                $query->where('status', $s->value);
            }
        }
        $query->orderBy($request->get('sort_by', 'clock_in_at'), $request->get('sort_order', 'desc'));
        return $query->paginate($request->get('per_page', 15));
    }

    public function getTimecardById(string $uuid): ?Timecard
    {
        return Timecard::with('staff')->find($uuid);
    }

    public function getOrFailTimecardById(string $uuid): Timecard
    {
        return Timecard::with('staff')->findOrFail($uuid);
    }

    public function createTimecard(array $data): Timecard
    {
        return Timecard::create($data);
    }

    public function updateTimecard(string $uuid, array $data): Timecard
    {
        $tc = $this->getOrFailTimecardById($uuid);
        $tc->update($data);
        return $tc->fresh();
    }

    public function deleteTimecard(string $uuid): void
    {
        $this->getOrFailTimecardById($uuid)->delete();
    }
}
