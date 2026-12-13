<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class CmsSection extends Model
{
    protected $fillable = ['cms_page_id', 'section_key', 'component_type', 'name', 'sort_order', 'is_enabled', 'content', 'settings'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean', 'content' => 'array', 'settings' => 'array'];
    }

    public function page() { return $this->belongsTo(CmsPage::class, 'cms_page_id'); }
    public function mediaUsages() { return $this->morphMany(CmsMediaUsage::class, 'usable'); }

    protected static function booted(): void
    {
        static::saved(function (CmsSection $section) {
            if (! Schema::hasTable('cms_media_usages') || ! Schema::hasTable('cms_media')) return;
            $section->mediaUsages()->delete();
            foreach ($section->content ?? [] as $field => $value) {
                if (($field === 'media_id' || str_ends_with($field, '_media_id')) && filter_var($value, FILTER_VALIDATE_INT) !== false && CmsMedia::whereKey($value)->exists()) {
                    $section->mediaUsages()->create(['cms_media_id' => (int) $value, 'field_name' => $field, 'created_at' => now()]);
                }
            }
        });
        static::deleting(fn (CmsSection $section) => Schema::hasTable('cms_media_usages') ? $section->mediaUsages()->delete() : null);
    }
}
