<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

/**
 * دسترسی CRM:
 * - همهٔ اعضای میزکار می‌توانند پرونده‌ها را ببینند (دادهٔ تیمی)
 * - ویرایش: مدیر/مالک میزکار، مسئول پرونده، یا سازنده
 * - حذف: مدیر/مالک میزکار
 */
class CustomerPolicy
{
    public function view(User $user, Customer $customer): bool
    {
        return $user->workspace_id === $customer->workspace_id;
    }

    public function create(User $user): bool
    {
        return $user->workspace_id !== null;
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->workspace_id === $customer->workspace_id
            && (
                $user->isAdmin()
                || $customer->owner_user_id === $user->id
                || $customer->created_by === $user->id
            );
    }

    public function delete(User $user, Customer $customer): bool
    {
        return $user->workspace_id === $customer->workspace_id
            && $user->isAdmin();
    }
}
