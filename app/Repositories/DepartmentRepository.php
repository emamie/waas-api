<?php

namespace App\Repositories;

use App\Models\Department;
use App\Repositories\Contracts\DepartmentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepartmentRepository implements DepartmentRepositoryInterface {

    public function getAllDepartments(Request $request, string $channel_id) {
        $query = Department::with('channel')->where('channel_id', $channel_id);

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return $query->paginate($request->per_page ?? 10);
    }

    public function getOrFailDepartmentById(string $department_id, string $channel_id) {
        return Department::with('channel')->where('channel_id', $channel_id)->findOrFail($department_id);
    }

    public function createDepartment(array $data, string $channel_id) {
        $data['id'] = (string) Str::uuid();
        $data['channel_id'] = $channel_id;
        return Department::create($data);
    }

    public function updateDepartment(string $department_id, array $data, string $channel_id) {
        $department = Department::where('channel_id', $channel_id)->findOrFail($department_id);
        $department->update($data);
        return $department;
    }

    public function deleteDepartment(string $department_id, string $channel_id) {
        $department = Department::where('channel_id', $channel_id)->findOrFail($department_id);
        $department->delete();
    }

    public function getDepartmentsByUuids(array $uuids) {
        return Department::with('channel')->whereIn('id', $uuids)->get();
    }
}