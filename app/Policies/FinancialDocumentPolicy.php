<?php

namespace App\Policies;

use App\Models\FinancialDocument;
use App\Models\User;

/**
 * سند مالی — ثبت توسط مدیر/مالک یا مسئول همان پروندهٔ مشتری.
 * دیدن: همهٔ اعضا (مانند خود پرونده).
 */
class FinancialDocumentPolicy
{
    public function view(User $user, FinancialDocument $document): bool
    {
        return $user->workspace_id === $document->workspace_id;
    }

    public function create(User $user, \App\Models\Customer $customer): bool
    {
        return $user->workspace_id === $customer->workspace_id
            && (
                $user->isAdmin()
                || $customer->owner_user_id === $user->id
            );
    }

    public function update(User $user, FinancialDocument $document): bool
    {
        return $user->workspace_id === $document->workspace_id
            && $user->isAdmin();
    }
}
