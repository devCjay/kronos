<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CmsPage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'route_name', 'page_type', 'status', 'locale',
        'meta_title', 'meta_description', 'meta_keywords', 'social_title',
        'social_description', 'social_image_id', 'canonical_url', 'robots_index',
        'robots_follow', 'published_at', 'scheduled_at', 'created_by', 'updated_by',
        'published_by',
    ];

    protected function casts(): array
    {
        return [
            'robots_index' => 'boolean',
            'robots_follow' => 'boolean',
            'published_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function sections()
    {
        return $this->hasMany(CmsSection::class)->orderBy('sort_order');
    }

    public function enabledSections()
    {
        return $this->sections()->where('is_enabled', true);
    }

    public function revisions()
    {
        return $this->hasMany(CmsRevision::class)->orderByDesc('revision_number');
    }

    public function socialImage()
    {
        return $this->belongsTo(CmsMedia::class, 'social_image_id');
    }
    public function legalMetadata() { return $this->hasOne(CmsLegalMetadata::class); }

    public function creator() { return $this->belongsTo(Admin::class, 'created_by'); }
    public function updater() { return $this->belongsTo(Admin::class, 'updated_by'); }
    public function publisher() { return $this->belongsTo(Admin::class, 'published_by'); }
    public function auditLogs() { return $this->hasMany(CmsAuditLog::class); }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
