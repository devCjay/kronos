<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsAuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['admin_id', 'cms_page_id', 'cms_revision_id', 'action', 'from_status', 'to_status', 'change_summary', 'context', 'ip_address', 'user_agent', 'created_at'];
    protected function casts(): array { return ['context' => 'array', 'created_at' => 'datetime']; }
    public function actor() { return $this->belongsTo(Admin::class, 'admin_id'); }
    public function page() { return $this->belongsTo(CmsPage::class, 'cms_page_id'); }
    public function revision() { return $this->belongsTo(CmsRevision::class, 'cms_revision_id'); }
}
