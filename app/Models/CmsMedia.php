<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CmsMedia extends Model
{
    use SoftDeletes;

    protected $table = 'cms_media';
    protected $fillable = ['disk', 'path', 'filename', 'mime_type', 'extension', 'size', 'width', 'height', 'alt_text', 'caption', 'checksum', 'uploaded_by'];

    public function uploader() { return $this->belongsTo(Admin::class, 'uploaded_by'); }
    public function usages() { return $this->hasMany(CmsMediaUsage::class); }
    public function socialPages() { return $this->hasMany(CmsPage::class, 'social_image_id'); }
}
