<?php

namespace Tests\Unit;

use App\Models\Admin;
use App\Models\CmsMedia;
use App\Models\CmsPage;
use App\Policies\CmsMediaPolicy;
use App\Policies\CmsPagePolicy;
use PHPUnit\Framework\TestCase;

class CmsPermissionPolicyTest extends TestCase
{
    public function test_active_legacy_admin_keeps_cms_access_when_permissions_are_unset(): void
    {
        $admin = new Admin(['status' => 1]);
        $page = new CmsPage(['page_type' => 'standard', 'status' => 'draft']);

        $this->assertTrue((new CmsPagePolicy())->update($admin, $page));
        $this->assertTrue((new CmsPagePolicy())->publish($admin, $page));
        $this->assertTrue((new CmsMediaPolicy())->create($admin));
    }

    public function test_restricted_editor_cannot_publish_or_manage_media(): void
    {
        $admin = new Admin(['status' => 1, 'cms_permissions' => ['cms.view', 'cms.edit']]);
        $page = new CmsPage(['page_type' => 'standard', 'status' => 'draft']);

        $this->assertTrue((new CmsPagePolicy())->update($admin, $page));
        $this->assertFalse((new CmsPagePolicy())->publish($admin, $page));
        $this->assertFalse((new CmsPagePolicy())->restore($admin, $page));
        $this->assertFalse((new CmsMediaPolicy())->create($admin));
    }

    public function test_legal_approval_and_publication_are_independent_capabilities(): void
    {
        $approver = new Admin(['status' => 1, 'cms_permissions' => ['cms.view', 'cms.legal.approve']]);
        $publisher = new Admin(['status' => 1, 'cms_permissions' => ['cms.view', 'cms.legal.publish']]);
        $page = new CmsPage(['page_type' => 'legal', 'status' => 'draft']);
        $policy = new CmsPagePolicy();

        $this->assertTrue($policy->approveLegal($approver, $page));
        $this->assertFalse($policy->publish($approver, $page));
        $this->assertFalse($policy->approveLegal($publisher, $page));
        $this->assertTrue($policy->publish($publisher, $page));
    }
}
