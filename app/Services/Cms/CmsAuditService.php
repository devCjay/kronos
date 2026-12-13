<?php

namespace App\Services\Cms;

use App\Models\Admin;
use App\Models\CmsAuditLog;
use App\Models\CmsPage;
use App\Models\CmsRevision;
use Illuminate\Support\Facades\Schema;

class CmsAuditService
{
    public function record(string $action, ?Admin $actor = null, ?CmsPage $page = null, ?CmsRevision $revision = null, array $details = []): ?CmsAuditLog
    {
        if (! Schema::hasTable('cms_audit_logs')) return null;

        $request = app()->runningInConsole() ? null : request();
        return CmsAuditLog::create([
            'admin_id' => $actor?->id,
            'cms_page_id' => $page?->id,
            'cms_revision_id' => $revision?->id,
            'action' => $action,
            'from_status' => $details['from_status'] ?? null,
            'to_status' => $details['to_status'] ?? null,
            'change_summary' => $details['change_summary'] ?? null,
            'context' => array_filter($details['context'] ?? [], fn ($value) => $value !== null),
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 500) : 'scheduler',
            'created_at' => now(),
        ]);
    }
}
