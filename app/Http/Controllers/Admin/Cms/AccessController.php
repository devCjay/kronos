<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\Cms\CmsAuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;

class AccessController extends Controller
{
    public function __construct(private readonly CmsAuditService $audit) {}

    public function index(Request $request)
    {
        abort_unless($request->user('admin')->canCms('cms.permissions.manage'), 403);
        abort_unless(Schema::hasColumn('admins', 'cms_permissions'), 503, 'CMS access-control migration required.');
        $page_title = __('CMS Access Control');
        $admins = Admin::orderBy('name')->get();
        $capabilities = config('cms.permissions', []);
        return view('templates.' . config('site.template') . '.blades.admin.cms.access.index', compact('page_title', 'admins', 'capabilities'));
    }

    public function update(Request $request, Admin $admin)
    {
        $actor = $request->user('admin');
        abort_unless($actor->canCms('cms.permissions.manage'), 403);
        abort_unless(Schema::hasColumn('admins', 'cms_permissions'), 503, 'CMS access-control migration required.');
        $validated = $request->validate([
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in(config('cms.permissions', [])), 'distinct'],
        ]);
        $permissions = array_values($validated['permissions'] ?? []);
        if ($actor->is($admin) && ! in_array('cms.permissions.manage', $permissions, true)) {
            $permissions[] = 'cms.permissions.manage';
        }
        $previous = $admin->cms_permissions;
        $admin->update(['cms_permissions' => $permissions]);
        $this->audit->record('permissions.updated', $actor, null, null, ['context' => [
            'target_admin_id' => $admin->id,
            'previous_permissions' => $previous ?? ['legacy_full_access'],
            'new_permissions' => $permissions,
        ]]);
        return back()->with('success', __('CMS access updated for :name.', ['name' => $admin->name]));
    }
}
