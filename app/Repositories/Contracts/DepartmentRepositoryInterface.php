<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\Request;

interface DepartmentRepositoryInterface {
    public function getAllDepartments(Request $request, string $channel_id);
    public function getOrFailDepartmentById(string $department_id, string $channel_id);
    public function createDepartment(array $data, string $channel_id);
    public function updateDepartment(string $department_id, array $data, string $channel_id);
    public function deleteDepartment(string $department_id, string $channel_id);
    public function getDepartmentsByUuids(array $uuids);
}