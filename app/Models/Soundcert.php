<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Soundcert extends Model
{
 	use HasFactory;
	use HasRoles;
	use LogsActivity;
    
	protected $primaryKey = 'soundcert_id';
	
	protected $casts = [
		'bilateral_symmetry'     =>  'array',
		'eyes'                   =>  'array',
		'mouth'                  =>  'array',
		'nasal'                  =>  'array',
		'pharynx_larynx_trachea' =>  'array',
		'cardio_vascular'        =>  'array',
		'pulmonary'              =>  'array',
		'digestive'              =>  'array',
		'genital_urinary'        =>  'array',
		'integument'             =>  'array',
		'mucoskel_vertbral'      =>  'array',
		'mucoskel_limbs'         =>  'array',
		'mucoskel_gait'          =>  'array',
		'vices'                  =>  'array',
		'nervous_system'         =>  'array',
		'hoof_health'            =>  'array',
		'any_other1'             =>  'array',
		'trypanosomiasis'        =>  'array',
		'babesiosis'             =>  'array',
		'endo_parasites'         =>  'array',
		'skin_scrapping_test'    =>  'array',
		'vaccines_teanus'        =>  'array',
		'vaccines_rabies'        =>  'array',
		'vaccines_others'        =>  'array',
		'hematology_tests'       =>  'array',
		'lft_renal_func_test'    =>  'array',
		'any_other2'             =>  'array',		
   ];
	
	
	
	
	/**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
		'goat_id',
		'bilateral_symmetry',
		'eyes',
		'mouth',
		'nasal',
		'pharynx_larynx_trachea',
		'cardio_vascular',
		'pulmonary',
		'digestive',
		'genital_urinary',
		'integument',
		'mucoskel_vertbral',
		'mucoskel_limbs',
		'mucoskel_gait',
		'vices',
		'nervous_system',
		'hoof_health',
		'any_other1',
		'trypanosomiasis',
		'babesiosis',
		'endo_parasites',
		'skin_scrapping_test',
		'vaccines_teanus',
		'vaccines_rabies',
		'vaccines_others',
		'hematology_tests',
		'lft_renal_func_test',
		'any_other2',
		'entered_by',
		'report_file_ref',
		'report_file_date',
		'report_file',
		'folder',
		'created_at',
		'updated_at',	
	];
		 
	public function user()
	{
		return $this->hasOne(User::class, 'id', 'entered_by');
	}
    // Customize log name
	protected static $logName = 'SoundCerts';

	// Only defined attribute will store in log while any change
	protected static $logAttributes = [
		'goat_id',
		'bilateral_symmetry',
		'eyes',
		'mouth',
		'nasal',
		'pharynx_larynx_trachea',
		'cardio_vascular',
		'pulmonary',
		'digestive',
		'genital_urinary',
		'integument',
		'mucoskel_vertbral',
		'mucoskel_limbs',
		'mucoskel_gait',
		'vices',
		'nervous_system',
		'hoof_health',
		'any_other1',
		'trypanosomiasis',
		'babesiosis',
		'endo_parasites',
		'skin_scrapping_test',
		'vaccines_teanus',
		'vaccines_rabies',
		'vaccines_others',
		'hematology_tests',
		'lft_renal_func_test',
		'any_other2',
		'entered_by',
		'report_file_ref',
		'report_file_date',
		'report_file',
		'folder',
		'created_at',
		'updated_at',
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
