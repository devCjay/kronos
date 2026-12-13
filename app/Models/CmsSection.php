<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsSection extends Model
{
    protected $fillable = ['cms_page_id', 'section_key', 'component_type', 'name', 'sort_order', 'is_enabled', 'content', 'settings'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'content' => 'array', 'settings' => 'array'];
    }

    public function page() { return $this->belongsTo(CmsPage::class, 'cms_page_id'); }
    public function mediaUsages() { return $this->morphMany(CmsMediaUsage::class, 'usable'); }
}
