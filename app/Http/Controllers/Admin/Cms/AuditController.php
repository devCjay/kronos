<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\CmsAuditLog;
use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', CmsPage::class);
        $page_title = __('CMS Audit Log');
        $ready = Schema::hasTable('cms_audit_logs');
        $logs = collect();
        if ($ready) {
            $query = CmsAuditLog::with(['actor', 'page'])->latest('created_at');
            if ($request->filled('action')) $query->where('action', $request->string('action'));
            if ($request->filled('page')) $query->where('cms_page_id', $request->integer('page'));
            $logs = $query->paginate(getSetting('pagination', 20))->withQueryString();
        }
        $pages = $ready ? CmsPage::orderBy('title')->get(['id', 'title', 'locale']) : collect();
        $actions = $ready ? CmsAuditLog::query()->distinct()->orderBy('action')->pluck('action') : collect();
        return view('templates.' . config('site.template') . '.blades.admin.cms.audit.index', compact('page_title', 'ready', 'logs', 'pages', 'actions'));
    }
}
