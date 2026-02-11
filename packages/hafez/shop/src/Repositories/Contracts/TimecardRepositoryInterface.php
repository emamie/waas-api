<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Timecard;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TimecardRepositoryInterface
{
    public function getAllTimecards(Request $request): LengthAwarePaginator;

    public function getTimecardById(string $uuid): ?Timecard;

    public function getOrFailTimecardById(string $uuid): Timecard;

    public function createTimecard(array $data): Timecard;

    public function updateTimecard(string $uuid, array $data): Timecard;

    public function deleteTimecard(string $uuid): void;
}
