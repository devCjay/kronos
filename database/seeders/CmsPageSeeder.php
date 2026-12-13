<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\CmsPage;
use Illuminate\Database\Seeder;

class CmsPageSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = Admin::query()->value('id');
        $page = CmsPage::firstOrCreate(
            ['slug' => 'home', 'locale' => config('cms.default_locale')],
            [
                'title' => 'Homepage', 'route_name' => 'home', 'page_type' => 'home',
                'status' => 'draft', 'robots_index' => true, 'robots_follow' => true,
                'created_by' => $adminId, 'updated_by' => $adminId,
            ]
        );

        $page->sections()->firstOrCreate(['section_key' => 'hero'], [
            'component_type' => 'hero', 'name' => 'Hero', 'sort_order' => 10,
            'is_enabled' => true, 'content' => [], 'settings' => ['preset' => 'default'],
        ]);
    }
}
