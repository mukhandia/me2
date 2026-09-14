<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\User;

/**
 * @deprecated Prefer AuditLogger for new code. Kept for existing portal controllers.
 */
class RecordsAuditLog
{
    public function __construct(private AuditLogger $auditLogger) {}

    public function record(?User $user, string $action, string $result = 'success'): AuditLog
    {
        return $this->auditLogger->record($user, $action, $result);
    }
}
