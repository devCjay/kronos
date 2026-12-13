<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\CmsMedia;

class CmsMediaPolicy
{
    public function before(Admin $admin): ?bool { return $admin->status === 'active' ? null : false; }
    public function viewAny(Admin $admin): bool { return true; }
    public function view(Admin $admin, CmsMedia $media): bool { return true; }
    public function create(Admin $admin): bool { return true; }
    public function update(Admin $admin, CmsMedia $media): bool { return true; }
    public function delete(Admin $admin, CmsMedia $media): bool { return true; }
}
