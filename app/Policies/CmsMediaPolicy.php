<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\CmsMedia;

class CmsMediaPolicy
{
    public function before(Admin $admin): ?bool
    {
        return in_array($admin->status, [1, '1', true, 'active'], true) ? null : false;
    }
    public function viewAny(Admin $admin): bool { return $admin->canCms('cms.view'); }
    public function view(Admin $admin, CmsMedia $media): bool { return $admin->canCms('cms.view'); }
    public function create(Admin $admin): bool { return $admin->canCms('cms.media.manage'); }
    public function update(Admin $admin, CmsMedia $media): bool { return $admin->canCms('cms.media.manage'); }
    public function delete(Admin $admin, CmsMedia $media): bool { return $admin->canCms('cms.media.manage'); }
}
