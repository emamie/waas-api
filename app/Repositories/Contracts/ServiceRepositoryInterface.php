<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\Request;

interface ServiceRepositoryInterface {
    public function getAllServices(Request $request);
    public function getOrFailServiceById(string $service_id);
    public function createService(array $data);
    public function updateService(string $service_id, array $data);
    public function deleteService(string $service_id);
}