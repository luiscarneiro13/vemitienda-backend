<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Policies;

use App\Domain\Catalog\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as AuthUser;

class PaymentMethodPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $this->hasPermission($authUser, 'ViewAny:PaymentMethod');
    }

    public function view(AuthUser $authUser, PaymentMethod $paymentMethod): bool
    {
        return $this->canAccessRecord($authUser, $paymentMethod, 'View:PaymentMethod');
    }

    public function create(AuthUser $authUser): bool
    {
        return $this->hasPermission($authUser, 'Create:PaymentMethod');
    }

    public function update(AuthUser $authUser, PaymentMethod $paymentMethod): bool
    {
        return $this->canAccessRecord($authUser, $paymentMethod, 'Update:PaymentMethod');
    }

    public function delete(AuthUser $authUser, PaymentMethod $paymentMethod): bool
    {
        return $this->canAccessRecord($authUser, $paymentMethod, 'Delete:PaymentMethod');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $this->hasPermission($authUser, 'DeleteAny:PaymentMethod');
    }

    public function restore(AuthUser $authUser, PaymentMethod $paymentMethod): bool
    {
        return $this->canAccessRecord($authUser, $paymentMethod, 'Restore:PaymentMethod');
    }

    public function forceDelete(AuthUser $authUser, PaymentMethod $paymentMethod): bool
    {
        return $this->canAccessRecord($authUser, $paymentMethod, 'ForceDelete:PaymentMethod');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $this->hasPermission($authUser, 'ForceDeleteAny:PaymentMethod');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $this->hasPermission($authUser, 'RestoreAny:PaymentMethod');
    }

    public function replicate(AuthUser $authUser, PaymentMethod $paymentMethod): bool
    {
        return $this->canAccessRecord($authUser, $paymentMethod, 'Replicate:PaymentMethod');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $this->hasPermission($authUser, 'Reorder:PaymentMethod');
    }

    private function hasPermission(AuthUser $authUser, string $permission): bool
    {
        if ($this->isSuperAdmin($authUser)) {
            return false;
        }

        return $authUser->can($permission);
    }

    private function canAccessRecord(AuthUser $authUser, Model $record, string $permission): bool
    {
        if ($this->isSuperAdmin($authUser)) {
            return false;
        }

        return $authUser->can($permission)
            && $authUser instanceof User
            && $authUser->companies()->whereKey($record->company_id)->exists();
    }

    private function isSuperAdmin(AuthUser $authUser): bool
    {
        return method_exists($authUser, 'hasRole') && $authUser->hasRole('super_admin');
    }
}
