<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\CmsPage;

class CmsPagePolicy
{
    public function before(Admin $admin): ?bool
    {
        return in_array($admin->status, [1, '1', true, 'active'], true) ? null : false;
    }

    public function viewAny(Admin $admin): bool { return $admin->canCms('cms.view'); }
    public function view(Admin $admin, CmsPage $page): bool { return $admin->canCms('cms.view'); }
    public function create(Admin $admin): bool { return $admin->canCms('cms.edit'); }
    public function update(Admin $admin, CmsPage $page): bool { return $admin->canCms($page->page_type === 'legal' ? 'cms.legal.edit' : 'cms.edit'); }
    public function publish(Admin $admin, CmsPage $page): bool { return $admin->canCms($page->page_type === 'legal' ? 'cms.legal.publish' : 'cms.publish'); }
    public function schedule(Admin $admin, CmsPage $page): bool { return $admin->canCms('cms.schedule') && $this->publish($admin, $page); }
    public function approveLegal(Admin $admin, CmsPage $page): bool { return $page->page_type === 'legal' && $admin->canCms('cms.legal.approve'); }
    public function delete(Admin $admin, CmsPage $page): bool { return $page->status !== 'published' && $this->update($admin, $page); }
    public function restore(Admin $admin, CmsPage $page): bool { return $admin->canCms('cms.rollback') && ($page->page_type !== 'legal' || $admin->canCms('cms.legal.edit')); }
}
