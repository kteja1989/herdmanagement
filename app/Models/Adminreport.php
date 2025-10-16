<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Adminreport extends Model
{
    use HasFactory;
	 use HasRoles;
    use LogsActivity;
	 
    
	protected $primaryKey = 'adminreport_id';
	
	protected $fillable = [
	
  'adminreport_id' ,
  'allowed_id' ,
  'doc_version',
  'doc_version_number',
  'doc_version_date',
  'doc_supercedes',
  'doc_supercedes_rev',
  'doc_supercedes_date',
  'report_id',
  'report_title',
  'report_gist',
  'folder',
  'filename',
  'date_uploaded',
  'uploaded_by',
  'notes'
	];
	
	public function repAllowed()
    {
      return $this->hasOne(User::class, 'id', 'allowed_id');
    }
    
    public function uploader()
    {
      return $this->hasOne(User::class, 'id', 'uploaded_by');
    }
	 
	 // Customize log name
    protected static $logName = 'Adminreport';

    // Only defined attribute will store in log while any change
    protected static $logAttributes = [
        'adminreport_id' ,
			'allowed_id' ,
			'doc_version',
		  'doc_version_number',
		  'doc_version_date',
		  'doc_supercedes',
		  'doc_supercedes_rev',
		  'doc_supercedes_date',
		  'report_id',
		  'report_title',
		  'report_gist',
		  'folder',
		  'filename',
		  'date_uploaded',
		  'uploaded_by',
		  'notes'
    ];
    
    // Customize log description
    public function getDescriptionForEvent(string $eventName): string
    {
        return "This model has been {$eventName}";
    }

    public function getActivitylogOptions(): getActivitylogOptions{
      return LogOptions::defaults();
    }

}
