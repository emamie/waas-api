<?php

namespace App\Repositories\Contracts;

use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProvinceCityRepositoryInterface {

    public function getAllProvinces(): Collection;
    public function getProvinceById(int $province_id): ?Province;
    public function getOrFailProvinceById(int $province_id): Province;
    public function getCitiesForProvince(int $province_id): Collection;
    public function getAllCitiesPaginated(Request $request): LengthAwarePaginator;

}
