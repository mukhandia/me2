<?php

namespace App\Security;

use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Database\Eloquent\Model;

class SensitiveAudit
{
    public const ROLE_ASSIGNED = 'comic.role.assigned';

    public const ROLE_REMOVED = 'comic.role.removed';

    public const CRISIS_ACCESSED = 'comic.crisis.accessed';

    public const REPORT_EXPORTED = 'comic.report.exported';

    public const ASSESSMENT_PUBLISHED = 'comic.assessment.published';

    public function __construct(private AuditLogger $logger) {}

    /**
     * @param  array<string, mixed>|null  $context
     */
    public function record(?User $user, string $event, string $action, ?Model $auditable = null, ?array $context = null): void
    {
        $this->logger->record($user, $action, 'success', $event, $auditable, null, $context);
    }
}
