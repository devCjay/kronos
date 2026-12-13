<?php

namespace App\Models;

use LogicException;
use Illuminate\Database\Eloquent\Model;

class CmsRevision extends Model
{
    public $timestamps = false;
    const UPDATED_AT = null;

    protected $fillable = ['cms_page_id', 'revision_number', 'snapshot', 'change_summary', 'created_by', 'published_at', 'created_at'];

    protected function casts(): array
    {
        return ['snapshot' => 'array', 'published_at' => 'datetime', 'created_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('CMS revisions are immutable.'));
        static::deleting(fn () => throw new LogicException('CMS revisions are immutable.'));
    }

    public function page() { return $this->belongsTo(CmsPage::class, 'cms_page_id'); }
    public function creator() { return $this->belongsTo(Admin::class, 'created_by'); }
}
