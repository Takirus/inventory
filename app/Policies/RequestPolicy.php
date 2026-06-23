<?php

namespace App\Policies;

use App\Models\Request;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view all requests');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Request $request): bool
    {
        return $user->can('view request details') ||
            ($request->user_id === $user->id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create request') ||
            ($user->hasRole('engineer'));
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Request $request): bool
    {
        return $user->can('edit request');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Request $request): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Request $request): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Request $request): bool
    {
        return false;
    }

    /**
     * Проверка на наличие прав для прикрепления заявки
     */
    public function assign(User $user, Request $request): bool
    {
        return $user->can('assign request');
    }

    /**
     * Проверка на наличие прав для закрытия заявки
     */
    public function close(User $user, Request $request): bool
    {
        return $user->can('close request');
    }

    /**
     * Проверка на наличие прав для комментирования заявки
     */
    public function comment(User $user, Request $request): bool
    {
        return $user->can('comment request');
    }


}
