<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Gate;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;
use Illuminate\Log\Logger;
use Log;

class Herdassent extends Model
{
	use HasFactory;
	use HasRoles;
	use LogsActivity;
	
	protected $table = 'herdassents';
    
	protected $primaryKey = 'herdassent_id';

	protected $fillable = [
		'herd_id',
		'allowed_id',
		'start_date',
		'end_date',
		'status',
    ];
	 
   public function users()
   {
      return $this->hasOne(User::class, 'id', 'allowed_id');
   }

	public function herd()
   {
      return $this->hasOne(Herd::class, 'herd_id', 'herd_id');
   }
	 
    // Customize log name
    protected static $logName = 'Herdassent';

    // Only defined attribute will store in log while any change
    protected static $logAttributes = [
		'herd_id',
		'allowed_id',
		'start_date',
		'end_date',
		'status',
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
