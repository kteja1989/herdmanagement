<?php

namespace App\Http\Livewire\Administration;

use Livewire\Component;

use Illuminate\Support\Facades\Gate;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

use App\Models\Adminreport;

use App\Traits\Base;
use App\Traits\HerdFileUploadTrait;
use App\Traits\Fileupload;

use App\Models\Goat;

use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Validator;
use File;

use Carbon\Carbon;
use Illuminate\Log\Logger;
use Log;

class ConsolidatedReports extends Component
{
	use Base;
   use WithFileUploads;
   use HerdFileUploadTrait;
	
	//variables
	public $soundCert = [], $filetype = null;
	public $doNotShowFormArray = [1, 29, 30, 33, 34 ];
	
	public $doc_version, $doc_version_date, $doc_version_rev; 
	public $doc_supercedes, $doc_supercedes_rev, $doc_supercedes_date;
	public $report_id, $report_title = "Choose A Report", $report_gist, $notes, $folder ;
	public $addNew = true, $fileref=[];
	public $goatSoundCertNull = [];

	//error message
	public $errMessage;

	//panels form
	public $showAdminRepForm = false;
	public $repAdminInfos = [];
	public $showSoundCertTable = false;
	//panels
	public $certSound = false;
	public $annualHealth = false;
	public $showRepTable = false;
	
	public function render()
	{
		return view('livewire.administration.consolidated-reports');
	}
	
	public function showCertSoundInfo()
	{
		$this->resetAdminreportForm();
		//set form variables
		$this->report_id = 1;
		$this->report_title = "Soundness Certificate";
		$this->filetype = "sndcert";
		
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id, )->latest('created_at')->get();
		$this->setControDocInfos($repLatest);
		
		$this->goatSoundCertNull = Goat::where('sound_cert', null)->get();
		//dd($goatSoundCertNull);
		$this->showSoundCertTable = true;
		// always true for all forms.
		if(in_array($this->report_id, $this->doNotShowFormArray))
		{
			$this->showAdminRepForm = false;
		} 
		
		//panel openings
		$this->showRepTable = true;
		
	}
	
	
	// Purchase Record Button Code
	public function showPurchRecordInfo()
	{
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//set form variables
		$this->report_id = 7;
		$this->report_title = "Purchase Record";
		$this->filetype = "purchrec";
		
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	
	// Stock Consumption Record Button
	public function showStockConsumpInfo()
	{
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//set form variables
		$this->report_id = 10;
		$this->report_title = "Stock Consumption Record";
		$this->filetype = "stockconsumprec";
		
		$this->resetAdminreportForm();
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Pre Purchase Report Button
	public function showPrePurchaseInfo()
	{
		//set form variables
		$this->report_id = 11;
		$this->report_title = "Pre Purchase Record";
		$this->filetype = "prepurchrec";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Medicine Issuance Record Button
	public function showMedIssuInfo()
	{
		//set form variables
		$this->report_id = 13;
		$this->report_title = "Medicine Issuance Record";
		$this->filetype = "medissurec";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Fitness Certificate for Transportation of Goats Record Button
	public function showFitCertInfo()
	{
		//set form variables
		$this->report_id = 17;
		$this->report_title = "Fitness Certificate for Transportation of Goats";
		$this->filetype = "fitcert";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('adminreport_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Quarantine Summary Report Button
	public function showQuaSumInfo()
	{
		//set form variables
		$this->report_id = 19;
		$this->report_title = "Quarantine Summary Report";
		$this->filetype = "quarsumrep";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('adminreport_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Animal Receipt and Disposal
	public function showAniRecDisInfo()
	{
		//set form variables
		$this->report_id = 20;
		$this->report_title = "Animal Receipt and Disposal Record";
		$this->filetype = "anidisprec";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Quarantine Register Button
	public function showQuaRegInfo()
	{
		//set form variables
		$this->report_id = 21;
		$this->report_title = "Quarantine Register";
		$this->filetype = "quareg";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Feeding Register Button
	public function showFeedRegInfo()
	{
		//set form variables
		$this->report_id = 22;
		$this->report_title = "Feeding Register";
		$this->filetype = "feedreg";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	// Medicine Stock Button
	public function showMedStockInfo()
	{
		//set form variables
		$this->report_id = 28;
		$this->report_title = "Medicine Stock Record";
		$this->filetype = "medstock";
		
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	
	// Rehabilitation Approval Button
	public function showRehabAppInfo()
	{
		//set form variables
		$this->report_id = 29;
		$this->report_title = "Rehabilitation Approval Form";
		$this->filetype = "rehab";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		if(in_array($this->report_id, $this->doNotShowFormArray))
		{
			$this->colorClass = "bg-red-400 border border-gray-800 rounded shadow p-2";
			$this->showAdminRepForm = false;
		}  
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// NGO Checklist Button
	public function showNgoChecklistInfo()
	{
		//set form variables
		$this->report_id = 30;
		$this->report_title = "NGO Check List - Rehabilitation of Goats";
		$this->filetype = "ngo";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		if(in_array($this->report_id, $this->doNotShowFormArray))
		{
			$this->colorClass = "bg-red-400 border border-gray-800 rounded shadow p-2";
			$this->showAdminRepForm = false;
		}
		
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Defibrination Button
	public function showDefibrinationInfo()
	{
		//set form variables
		$this->report_id = 31;
		$this->report_title = "Defibrination Record";
		$this->filetype = "defib";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Plasma Stock Logbook Button
	public function showPlasmaStockLogInfo()
	{
		//set form variables
		$this->report_id = 32;
		$this->report_title = "Logbook for Plasma Stock Record";
		$this->filetype = "logbook";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Post Mortem Record Button
	public function showPostMortemInfo()
	{
		//set form variables
		$this->report_id = 33;
		$this->report_title = "Post Mortem Record";
		$this->filetype = "postmort";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		if(in_array($this->report_id, $this->doNotShowFormArray))
		{
			$this->colorClass = "bg-red-400 border border-gray-800 rounded shadow p-2";
			$this->showAdminRepForm = false;
		}
		
		//panel openings
		$this->showRepTable = true;
		
	}
	
	//Carcass Burial Record Button
	public function showCarcassBurialInfo()
	{
		//set form variables
		$this->report_id = 34;
		$this->report_title = "Carcass Burial Record";
		$this->filetype = "carcass";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		if(in_array($this->report_id, $this->doNotShowFormArray))
		{
			$this->colorClass = "rounded p-3 bg-red-600";
			$this->showAdminRepForm = false;
		}
		
		//panel openings
		$this->showRepTable = true;
		
	}
	
	// Annual Health Monitoring and Production Button
	public function showAnnHealthandProdInfo()
	{
		//set form variables
		$this->report_id = 35;
		$this->report_title = "Annual Health Monitoring and Production Card";
		$this->filetype = "annhealth";
		$this->resetAdminreportForm();
		$this->showSoundCertTable = false;
		//retrieve data based id
		$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id)->latest('created_at')->get();
		$this->setControDocInfos($repLatest);

		// always true for all forms.
		$this->showAdminRepForm = true; 
		//panel openings
		$this->showRepTable = true;
		
	}
	
	
	
	
	
	//----------------- nothing to modify below this line ----------------//
	
	//this is constant for all reports
	//document control infos.
	public function setControDocInfos($repLatest)
	{
		foreach($repLatest as $row)
		{
			$this->doc_version = $row->doc_version;
			$this->doc_version_rev = $row->doc_version_rev;
			$this->doc_version_date = $row->doc_version_date;
			$this->doc_supercedes = $row->doc_supercedes;
			$this->doc_supercedes_rev = $row->doc_supercedes_rev;
			$this->doc_supercedes_date = $row->doc_supercedes_date;
		}
	}
	
	//constant for all reports.
	public function addNewRep()
	{
		if($this->fileref != null)
      {
			$validatedData     = $this->validate(
			[
				'doc_version'  		=> 'required|string|regex:/^[A-Za-z0-9-_.\/\ ]+$/',
				'doc_version_rev' => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',
				'doc_version_date'   => 'required|date',
				'doc_supercedes'  	=> 'nullable|string|regex:/^[A-Za-z0-9-_.\/\ ]+$/',
				'doc_supercedes_rev' => 'nullable|string|regex:/^[A-Za-z0-9-_. ]+$/',
				'doc_supercedes_date' => 'nullable|date',
				'report_id'  			=> 'required|numeric',
				'report_title'       => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',
				'report_gist'        => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',				
				'notes'   		=> 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',
			],
			[
				'doc_version' => 'Doc No',
				'doc_version_rev' => 'Rev',
				'doc_version_date' => 'Date',
				'doc_supercedes' => 'Doc Supercedes',
				'doc_supercedes_rev' => 'Doc Supercedes',
				'doc_supercedes_date' => 'Doc Supercedes Date',
				'report_id' => 'Report ID',
				'report_title' => 'Report Title',
				'report_gist' => 'Report Gist',
				'notes' => 'Notes'
			]);
		
			$reps = new Adminreport();
			$reps->allowed_id = Auth::user()->id;
			$reps->doc_version = $this->doc_version;
			$reps->doc_version_rev = $this->doc_version_rev;
			$reps->doc_version_date = $this->doc_version_date;
			$reps->doc_supercedes = $this->doc_supercedes;
			$reps->doc_supercedes_rev = $this->doc_supercedes_rev;
			$reps->doc_supercedes_date = $this->doc_supercedes_date;
			$reps->report_id = $this->report_id;
			$reps->report_title = $this->report_title;
			$reps->report_gist = $this->report_gist;

			$reps->date_uploaded = date('Y-m-d');
			$reps->uploaded_by = Auth::user()->name;
			$reps->notes = $this->notes;
			//dd($reps);
			$reps->save();
		
		
			//
			$data = $this->validate(
			[
				 'fileref.*' => 'nullable|mimes:pdf'
			],
			[
				 'fileref.*' => 'The :attribute must be pdf only.'
			],
			[
				 'fileref.*' => 'Soundness Certificate File'
			]);
	  
			//$filetype = "sndcert"; //dont use this line, already defined.
			//
			$result = $this->uploadHerdFiles($reps->adminreport_id, $this->filetype, $this->fileref);
			$this->fileref = [];
			$this->resetAdminreportForm();
			
			Log::channel('activity')->info('Logged in user [ '.Auth::user()->name.' ] Saved New soundness certificate File for ID '.$reps->adminreport_id);
      }
		else {
			$this->errMessage = "Error: File Not Found";
		}  
	}
	
	public function resetAdminreportForm()
	{
		$this->doc_version = null;
		$this->doc_version_rev = null;
		$this->doc_version_date = null;
		$this->doc_supercedes = null;
		$this->doc_supercedes_rev = null;
		$this->doc_supercedes_date = null;
		//$this->report_title = null;
		$this->report_gist = null;
		$this->notes = null;
		$this->fileref = [];
	}
	
	
	// Download the certificate//
	public function downloadRep($adminreport_id)
    {
        $res = Adminreport::where('adminreport_id', $adminreport_id)->first();
        $path = "app/".$res->path.$res->folder.$res->filename;
        $path = storage_path($path);
        $headers = array(
            'Content-Type: application/pdf',
        );
        Log::channel('activity')->info('Logged in user [ '.Auth::user()->name.' ] Download requeste processed for SOP ID '.$adminreport_id);
        return response()->download($path);
    }
	 
	 
	 // Edit the certificate
	 
	 public function editRep($adminreport_id)
	 
	 {
		$editRep = Adminreport::where('adminreport_id', $adminreport_id)->first();
	 }
}
