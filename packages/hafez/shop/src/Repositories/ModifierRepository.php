<?php

namespace Hafez\Shop\Repositories;

use Hafez\Shop\Models\Modifier;
use Hafez\Shop\Repositories\Contracts\ModifierRepositoryInterface;
use Hafez\Shop\Enums\ModifierTypeEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ModifierRepository implements ModifierRepositoryInterface
{
    /**
     * Get all modifiers paginated
     */
    public function getAllModifiers(Request $request): LengthAwarePaginator
    {
        $query = Modifier::query();

        // Apply filters
        if ($request->filled('type')) {
            $typeValue = $request->type;
            $type = ModifierTypeEnum::coerce($typeValue);
            if ($type) {
                $query->where('type', $type->value);
            }
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            if (!empty($searchTerm)) {
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('display_name', 'ILIKE', '%' . $searchTerm . '%')
                      ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('per_page', 15);

        return $query->paginate($perPage);
    }

    /**
     * Get modifier by ID
     */
    public function getModifierById(string $uuid): ?Modifier
    {
        return Modifier::find($uuid);
    }

    /**
     * Get modifier by ID or fail
     */
    public function getOrFailModifierById(string $uuid): Modifier
    {
        return Modifier::findOrFail($uuid);
    }

    /**
     * Create a new modifier
     */
    public function createModifier(array $modifierData): Modifier
    {
        DB::beginTransaction();

        try {
            $modifier = Modifier::create($modifierData);

            DB::commit();
            return $modifier->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Update modifier
     */
    public function updateModifier(string $uuid, array $modifierData): Modifier
    {
        DB::beginTransaction();

        try {
            $modifier = $this->getOrFailModifierById($uuid);
            $modifier->update($modifierData);

            DB::commit();
            return $modifier->fresh();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Delete modifier (soft delete)
     */
    public function deleteModifier(string $uuid): void
    {
        $modifier = $this->getOrFailModifierById($uuid);
        $modifier->delete();
    }
}
