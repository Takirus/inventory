<?php

namespace App\Policies;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EquipmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view equipment');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Equipment $equipment): bool
    {
        return $user->can('view equipment details') ||
            ($equipment->user_id === $user->id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create equipment');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Equipment $equipment): bool
    {
        return $user->can('update equipment');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Equipment $equipment): bool
    {
        return $user->can('delete equipment');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Equipment $equipment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Equipment $equipment): bool
    {
        return false;
    }

    public function assign(User $user, Equipment $equipment): bool
    {
        return $user->can('assign equipment');
    }

    public function changeStatus(User $user, Equipment $equipment): bool
    {
        return $user->can('change equipment status');
    }

    public function import(User $user, Equipment $equipment): bool
    {
        return $user->can('import equipment');
    }

    public function export(User $user, Equipment $equipment): bool
    {
        return $user->can('export equipment');
    }
}
