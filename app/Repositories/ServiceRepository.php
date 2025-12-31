<?php

namespace App\Repositories;

use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceRepository implements ServiceRepositoryInterface {

    public function getAllServices(Request $request) {
        $query = Service::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('slug', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailServiceById(string $service_id) {
        return Service::findOrFail($service_id);
    }

    public function createService(array $data) {
        $data['id'] = (string) Str::uuid();
        return Service::create($data);
    }

    public function updateService(string $service_id, array $data) {
        $service = Service::findOrFail($service_id);
        $service->update($data);
        return $service;
    }

    public function deleteService(string $service_id) {
        $service = Service::findOrFail($service_id);
        $service->delete();
    }
}