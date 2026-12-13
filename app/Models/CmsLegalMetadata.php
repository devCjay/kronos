<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CmsLegalMetadata extends Model {
 protected $table='cms_legal_metadata'; protected $fillable=['cms_page_id','document_version','effective_date','approval_status','approved_by','approved_at','approval_note'];
 protected function casts(): array { return ['effective_date'=>'date','approved_at'=>'datetime']; }
 public function page(){return $this->belongsTo(CmsPage::class,'cms_page_id');} public function approver(){return $this->belongsTo(Admin::class,'approved_by');}
}
