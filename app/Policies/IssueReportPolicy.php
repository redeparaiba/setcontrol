<?php

namespace App\Policies;

use App\Models\IssueReport;
use App\Models\User;

class IssueReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, IssueReport $issueReport): bool
    {
        return $user->canAccessAdmin() || $user->isGestor() || $issueReport->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, IssueReport $issueReport): bool
    {
        if ($user->canAccessAdmin()) {
            return true;
        }

        return $issueReport->user_id === $user->id && $issueReport->isOpen();
    }

    public function delete(User $user, IssueReport $issueReport): bool
    {
        return $user->isRoot();
    }

    public function resolve(User $user, IssueReport $issueReport): bool
    {
        return $user->canAccessAdmin() && !$issueReport->isResolved();
    }

    public function close(User $user, IssueReport $issueReport): bool
    {
        return $user->canAccessAdmin();
    }
}
