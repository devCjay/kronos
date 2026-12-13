<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsMediaUsage extends Model
{
    public $timestamps = false;
    const UPDATED_AT = null;

    protected $fillable = ['cms_media_id', 'usable_type', 'usable_id', 'field_name', 'created_at'];

    public function media() { return $this->belongsTo(CmsMedia::class, 'cms_media_id'); }
    public function usable() { return $this->morphTo(); }
}
