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

    public function viewAny(Admin $admin): bool { return true; }
    public function view(Admin $admin, CmsPage $page): bool { return true; }
    public function create(Admin $admin): bool { return true; }
    public function update(Admin $admin, CmsPage $page): bool { return true; }
    public function publish(Admin $admin, CmsPage $page): bool { return true; }
    public function delete(Admin $admin, CmsPage $page): bool { return $page->status !== 'published'; }
    public function restore(Admin $admin, CmsPage $page): bool { return true; }
}
