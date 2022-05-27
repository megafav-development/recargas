<?php

namespace App\Policies;

use App\Models\ReceiptType;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReceiptTypePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        return (($user->role == User::ROLES['SUPER_ADMIN']) && $user->is_active);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ReceiptType  $receiptType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ReceiptType $receiptType)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        return (($user->role == User::ROLES['SUPER_ADMIN']) && $user->is_active);
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ReceiptType  $receiptType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ReceiptType $receiptType)
    {
        return (($user->role == User::ROLES['SUPER_ADMIN']) && $user->is_active);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ReceiptType  $receiptType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ReceiptType $receiptType)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ReceiptType  $receiptType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ReceiptType $receiptType)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ReceiptType  $receiptType
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ReceiptType $receiptType)
    {
        //
    }
}
