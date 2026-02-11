<?php

namespace Hafez\Shop\Repositories\Contracts;

use Hafez\Shop\Models\Modifier;
use Illuminate\Http\Request;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ModifierRepositoryInterface
{
    /**
     * Get all modifiers paginated
     */
    public function getAllModifiers(Request $request): LengthAwarePaginator;

    /**
     * Get modifier by ID
     */
    public function getModifierById(string $uuid): ?Modifier;

    /**
     * Get modifier by ID or fail
     */
    public function getOrFailModifierById(string $uuid): Modifier;

    /**
     * Create a new modifier
     */
    public function createModifier(array $modifierData): Modifier;

    /**
     * Update modifier
     */
    public function updateModifier(string $uuid, array $modifierData): Modifier;

    /**
     * Delete modifier (soft delete)
     */
    public function deleteModifier(string $uuid): void;
}
