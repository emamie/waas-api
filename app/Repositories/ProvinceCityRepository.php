<?php

namespace App\Repositories;

use App\Models\City;
use App\Models\Province;
use App\Repositories\Contracts\ProvinceCityRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

readonly class ProvinceCityRepository implements ProvinceCityRepositoryInterface {

    public function getAllProvinces(): Collection {
        return Province::all();
    }

    public function getProvinceById(int $province_id): ?Province {
        return Province::find($province_id);
    }

    public function getOrFailProvinceById(int $province_id): Province {
        return Province::findOrFail($province_id);
    }

    public function getCitiesForProvince(int $province_id): Collection {
        return City::query()
            ->where('province_id', $province_id)
            ->orderBy('title', 'ASC')
            ->get(['id', 'title', 'province_id']);
    }

    public function getAllCitiesPaginated(Request $request): LengthAwarePaginator {
        return City::query()
            ->filterSearchSort($request)
            ->paginate($request->per_page ?? 20);
    }

}
