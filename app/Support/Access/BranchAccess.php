<?php

namespace App\Support\Access;

use Illuminate\Support\Facades\Auth;

class BranchAccess
{
    /**
     * Enforce that the current user can access the given branch ID.
     * Aborts with 403 if forbidden.
     *
     * @param int|string|null $branchId
     * @return void
     */
    public static function enforce($branchId)
    {
        $user = Auth::user();
        if (!$user->canAccessBranch($branchId)) {
            abort(403, 'Unauthorized cross-branch access.');
        }
    }

    /**
     * Sanitize request data to force the user's branch ID if they are not an Admin.
     * Prevents non-admins from submitting another branch_id manually.
     *
     * @param array $data The validated request data
     * @return array The sanitized data
     */
    public static function sanitizeInput(array $data): array
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            $data['branch_id'] = $user->branch_id;
        }
        
        return $data;
    }
}
