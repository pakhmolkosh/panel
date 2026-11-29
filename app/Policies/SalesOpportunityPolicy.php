<?php

namespace App\Policies;

use App\Models\SalesOpportunity;
use App\Models\User;

class SalesOpportunityPolicy
{
    public function view(User $user, SalesOpportunity $opportunity): bool
    {
        return $user->workspace_id === $opportunity->workspace_id;
    }

    public function create(User $user, \App\Models\Customer $customer): bool
    {
        return $user->workspace_id === $customer->workspace_id
            && (
                $user->isAdmin()
                || $customer->owner_user_id === $user->id
                || $customer->created_by === $user->id
            );
    }

    /** تغییر مرحلهٔ فرصت: مدیر/مالک یا سازندهٔ فرصت */
    public function update(User $user, SalesOpportunity $opportunity): bool
    {
        return $user->workspace_id === $opportunity->workspace_id
            && (
                $user->isAdmin()
                || $opportunity->created_by === $user->id
            );
    }
}
