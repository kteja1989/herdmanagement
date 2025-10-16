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
use App\Models\Goat;
use App\Models\Soundcert;

use App\Traits\Base;
use App\Traits\HerdFileUploadTrait;
use App\Traits\Fileupload;

use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Validator;
use File;

use Carbon\Carbon;
use Illuminate\Log\Logger;
use Log;

class SoundnessCertificate extends Component
{
	use Base;
   use WithFileUploads;
   use HerdFileUploadTrait;
	
	//variables
	public $soundCert = [], $filetype = null;
	public $goatSoundCertAll = [];
	public $showOptions = false;
	
	//soundness certificate
	public $soundcertGoatId;
	public $goat_id, $certSound_id = null;
	public $goatIDSelected = false;
	public $bilatsym_handn, $bilatsym_body, $bilatsym_height;
	public $eyes_symmetry, $eyes_reflexes, $eyes_lids, $eyes_mucmemb, $eyes_cornea;
	public $mouth_lips, $mouth_tongue, $mouth_teeth, $mouth_gums, $mouth_mucmemb, $mouth_odour, $mouth_bite;
	public $nasal_symmetry, $nasal_airflow, $nasal_odour, $nasal_mucmemb, $nasal_exudate;
	public $plt_palpat, $plt_coughind, $plt_aucurest, $plt_aucuexer;
	public $cardvas_palpat, $cardvas_auscrest, $cardvas_auscexer;
	public $percuss_ion, $percuss_auscrest, $percuss_auscexer, $percuss_resprate;
	public $digest_percuss, $digest_auscrest, $digest_inspdung;
	public $genuri_external, $genuri_inspalp;
	public $integu_ment;
	public $mucoskelt_vc_symm,$mucoskelt_vc_palp,$mucoskelt_vc_manip,$mucoskelt_limb_symm;
	public $mucoskelt_limb_palp,$mucoskelt_limb_manip,$mucoskelt_gait_symm,$mucoskelt_gait_fmhs;
	public $mucoskelt_gait_onss,$mucoskelt_gait_onsway,$mucoskelt_gait_tbw;
	public $vices_cwdso, $vices_stabman, $vices_fldman;
	public $nervsys_norm, $nervsys_detail;
	public $hoofhealt_overgrown, $hoofhealt_normal, $hoofhealt_wounded;
	public $other_cond;
	public $trypanosom, $babesiosis, $endo_parasites, $scrapping_test;
	public $tetanus_vacc, $tetanus_vacc_date, $rabies_vacc, $rabies_vacc_date; 
	public $other_specify, $other_specify_date;
	public $hematology_test, $lft_renft, $other_info;
	
	public $doc_version, $doc_version_date, $doc_version_rev; 
	public $doc_supercedes, $doc_supercedes_rev, $doc_supercedes_date;
	public $report_id, $report_title, $report_gist, $notes, $folder ;
	public $addNew = true; 
	
	//all fileupload variables
	public $fileref=[];
	public $trypanosomrep=[];
	public $babesiosisrep=[];
	public $endoparasitrep=[];
	public $skinscraprep=[];
	public $tetanusrep=[];
	public $rabiesrep=[];
	public $otherrep=[];
	public $hematologyrep=[];
	public $lftrftrep=[];
	public $other2rep=[];
	
	//error message
	public $errMessage;

	//panels form
	public $showAdminRepForm = false;
	public $repAdminInfos = [];
	
	public $hideTrypanosomrep = true;
	public $hideBabesiosisrep = true;
	public $hideEndoparasitrep = true;
	public $hideSkinscraprep = true;
	public $hideTetanusrep = true;
	public $hideRabiesrep = true;
	public $hideOtherrep = true;
	public $hideHematologyrep = true;
	public $hideLftrftrep = true;
	public $hideOther2rep = true;

	//panels
	public $certSound = false;
	public $annualHealth = false;
	
	public $showRepTableA = false;
	public $showRepTableB = false;
	public $showRepTableC = false;
	public $showRepTableD = false;
	public $showRepTableE = false;
	public $showRepTableF = false;
		
	public $soundCertForm = false;
	public $uploadPanelVisible = true;
	
	public $showSoundPartForm = true;
	public $showAdminPartForm = true;
	//progress
	public $progress;
	
	//listeners
	protected $listeners = [
      'goatSelected' => 'selectedGoatId',
   ];
	
	public function render()
	{	
		
		return view('livewire.administration.soundness-certificate');
	}
	
	public function updatedSoundcertGoatId()
	{
		$goat_id = intval($this->soundcertGoatId);
		$this->goatSoundCertAll = Soundcert::where('goat_id', $goat_id)->get();
		
		if(count($this->goatSoundCertAll) > 0 )
		{
			$this->showCertSoundInfo();
			$this->showOptions = true;
		}
		else {
			$this->resetAdminreportForm();
			$this->showOptions = false;
		}
	}
	
	public function showCertSoundInfo()
	{
		$this->resetAdminreportForm();
		//set form variables
		$this->report_id = 1;
		$this->report_title = "Soundness Certificate";
		$this->filetype = "sndcert";
		
		//retrieve data based id
		//$this->repAdminInfos = Adminreport::where('report_id', $this->report_id)->get();
		
		//get the latest entry to fill control doc infos
		$repLatest =  Adminreport::where('report_id', $this->report_id, )->latest('created_at')->get();
		$this->setControDocInfos($repLatest);		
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
	
	public function selectedGoatId($params)
	{
		$this->goat_id = null;
		$this->goatIDSelected = false;
		$this->soundCertForm = false;
		$this->goatIDSelected = true;
		$this->goat_id = $params['goat_id'];
		$this->soundCertForm = true;
	}
	
	//constant for all reports.
	public function addNewRep()
	{
		if($this->fileref != null)
      {
			$validatedData     = $this->validate(
			[
				'doc_version'  		 => 'required|string|regex:/^[A-Za-z0-9-_.\/\ ]+$/',
				'doc_version_rev'     => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',
				'doc_version_date'    => 'required|date',
				'doc_supercedes'  	 => 'nullable|string|regex:/^[A-Za-z0-9-_.\/\ ]+$/',
				'doc_supercedes_rev'  => 'nullable|string|regex:/^[A-Za-z0-9-_. ]+$/',
				'doc_supercedes_date' => 'nullable|date',
				'report_id'  			 => 'required|numeric',
				'report_title'        => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',
				'report_gist'         => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',				
				'notes'   		       => 'required|string|regex:/^[A-Za-z0-9-_. ]+$/',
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
	  
			$this->filetype = "sndcert"; 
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
	
	public function saveSoundCertFiles()
	{
		//part A
		$input['bilateral_symmetry']['head_neck'] = $this->bilatsym_handn;
		$input['bilateral_symmetry']['body'] = $this->bilatsym_body;
		$input['bilateral_symmetry']['height'] = $this->bilatsym_height;
		
		$input['eyes']['symmetry'] = $this->eyes_symmetry;
		$input['eyes']['reflexes'] = $this->eyes_reflexes;
		$input['eyes']['lids'] = $this->eyes_lids;
		$input['eyes']['mucous_membrane'] = $this->eyes_mucmemb;
		$input['eyes']['cornea'] = $this->eyes_cornea;
		
		$input['mouth']['lips'] = $this->mouth_lips;
		$input['mouth']['tongue'] = $this->mouth_tongue;
		$input['mouth']['teeth'] = $this->mouth_teeth;
		$input['mouth']['gums'] = $this->mouth_gums;
		$input['mouth']['mucous_membrane'] = $this->mouth_mucmemb;
		$input['mouth']['odour'] = $this->mouth_odour;
		$input['mouth']['bite'] = $this->mouth_bite;
		
		$input['nasal']['symmetry'] = $this->nasal_symmetry;
		$input['nasal']['airflow'] = $this->nasal_airflow;
		$input['nasal']['odour'] = $this->nasal_odour;
		$input['nasal']['mucous_membrane'] = $this->nasal_mucmemb;
		$input['nasal']['exudate'] = $this->nasal_exudate;
		
		$input['pharynx_larynx_trachea']['palpat'] = $this->plt_palpat;
		$input['pharynx_larynx_trachea']['cough_induc'] = $this->plt_coughind;
		$input['pharynx_larynx_trachea']['auscul_rest'] = $this->plt_aucurest;
		$input['pharynx_larynx_trachea']['auscul_exer'] = $this->plt_aucuexer;
		
		$input['cardio_vascular']['palpat'] = $this->cardvas_palpat;
		$input['cardio_vascular']['auscul_rest'] = $this->cardvas_auscrest;
		$input['cardio_vascular']['auscul_exer'] = $this->cardvas_auscexer;
		
		$input['pulmonary']['percussion'] = $this->percuss_ion;
		$input['pulmonary']['auscul_rest'] = $this->percuss_auscrest;
		$input['pulmonary']['auscul_exer'] = $this->percuss_auscexer;
		$input['pulmonary']['resp_rate'] = $this->percuss_resprate;
		
		$input['digestive']['percussion'] = $this->digest_percuss;
		$input['digestive']['auscul_rest'] = $this->digest_auscrest;
		$input['digestive']['insp_dung'] = $this->digest_inspdung;

		$input['genital_urinary']['external'] = $this->genuri_external;
		$input['genital_urinary']['insp_palp'] = $this->genuri_inspalp;
		
		$input['integument']['integument'] = $this->integu_ment;
		
		$input['mucoskel_vertbral']['verteb_col'] = $this->mucoskelt_vc_symm;
		$input['mucoskel_vertbral']['palpation'] = $this->mucoskelt_vc_palp;
		$input['mucoskel_vertbral']['manipulation'] = $this->mucoskelt_vc_manip;
		
		$input['mucoskel_limbs']['limbs'] = $this->mucoskelt_limb_symm;
		$input['mucoskel_limbs']['limbs'] = $this->mucoskelt_limb_palp;
		$input['mucoskel_limbs']['limbs'] = $this->mucoskelt_limb_manip;
		
		$input['mucoskel_gait']['gait'] = $this->mucoskelt_gait_symm;
		$input['mucoskel_gait']['gait'] = $this->mucoskelt_gait_fmhs;
		$input['mucoskel_gait']['gait'] = $this->mucoskelt_gait_onss;		
		$input['mucoskel_gait']['gait'] = $this->mucoskelt_gait_onsway;
		$input['mucoskel_gait']['gait'] = $this->mucoskelt_gait_tbw;
		
		$input['vices']['cwdso'] = $this->vices_cwdso;		
		$input['vices']['stable_manners'] = $this->vices_stabman;
		$input['vices']['field_manners'] = $this->vices_fldman;		
		
		$input['nervous_system']['isgoat_nervous'] = $this->nervsys_norm;
		$input['nervous_system']['nervous_details'] = $this->nervsys_detail;			
		
		$input['hoof_health']['overgrown'] = $this->hoofhealt_overgrown;
		$input['hoof_health']['normal'] = $this->hoofhealt_normal;					
		$input['hoof_health']['wounded'] = $this->hoofhealt_wounded;	
		
		$input['any_other1']['other1'] = $this->other_cond;
		
		//part B
		$input['trypanosomiasis']['blood_smear'] = $this->trypanosom;
		$input['babesiosis']['blood_smear'] = $this->babesiosis;
		$input['endo_parasites']['blood_smear'] = $this->endo_parasites;
		$input['skin_scrapping_test']['scrap_test'] = $this->scrapping_test;
		
		//part C
		$input['vaccines_teanus']['tetanus'] = $this->tetanus_vacc;
		$input['vaccines_teanus']['tetanus_date'] = $this->tetanus_vacc_date;
		$input['vaccines_rabies']['rabies'] = $this->rabies_vacc;
		$input['vaccines_rabies']['rabies_date'] = $this->rabies_vacc_date;
		$input['vaccines_others']['others'] = $this->other_specify;
		$input['vaccines_others']['others_date'] = $this->other_specify_date;
		
		//part C
		$input['hematology_tests']['hemet'] = $this->hematology_test;
		$input['lft_renal_func_test']['lft_renft'] = $this->lft_renft;
		$input['any_other2']['other_info2'] = $this->other_info;
		
		$sndCert = new Soundcert();
		$sndCert->goat_id = intval($this->goat_id);
		$sndCert->bilateral_symmetry = $input['bilateral_symmetry'];
		$sndCert->eyes = $input['eyes'];
		$sndCert->mouth = $input['mouth'];
		$sndCert->nasal = $input['nasal'];
		$sndCert->pharynx_larynx_trachea = $input['pharynx_larynx_trachea'];
		$sndCert->cardio_vascular = $input['cardio_vascular'];
		$sndCert->pulmonary = $input['pulmonary'];
		$sndCert->digestive = $input['digestive'];
		$sndCert->genital_urinary = $input['genital_urinary'];
		$sndCert->integument = $input['integument'];
		$sndCert->mucoskel_vertbral = $input['mucoskel_vertbral']['verteb_col'];
		$sndCert->mucoskel_limbs = $input['mucoskel_limbs']['limbs'];
		$sndCert->mucoskel_gait = $input['mucoskel_gait']['gait'];
		$sndCert->vices = $input['vices'];
		$sndCert->nervous_system = $input['nervous_system'];
		$sndCert->hoof_health = $input['hoof_health'];
		$sndCert->any_other1 = $input['any_other1'];
		$sndCert->trypanosomiasis = $input['trypanosomiasis'];
		$sndCert->babesiosis = $input['babesiosis'];
		$sndCert->endo_parasites = $input['endo_parasites'];
		$sndCert->skin_scrapping_test = $input['skin_scrapping_test'];
		$sndCert->vaccines_teanus = $input['vaccines_teanus'];
		$sndCert->vaccines_rabies =$input['vaccines_rabies'];
		$sndCert->vaccines_others = $input['vaccines_others'];
		$sndCert->hematology_tests = $input['hematology_tests'];
		$sndCert->lft_renal_func_test = $input['lft_renal_func_test'];
		$sndCert->any_other2 = $input['any_other2'];
		$sndCert->entered_by = ucfirst(Auth::user()->name);
		$sndCert->report_file_ref = null;
		$sndCert->report_file_date = date('Y-m-d');
		$sndCert->report_file = null;
		$sndCert->folder = "soundcerts";
		//dd($sndCert);
		$sndCert->save();
		//for test, comment right below uncomment next
		$this->certSound_id = $sndCert->soundcert_id;
		//$this->certSound_id = 1; 
		$this->resetSndCertForm();
		
		$res = [];
		
		if($this->trypanosomrep != null)
      {
			$filetype = "trypanosomrep";
			$res['1'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->trypanosomrep);
			$this->trypanosomrep = null;
			$this->resetValidation();
			$this->hideTrypanosomrep = false;
		}
		
		if($this->babesiosisrep != null)
      {
			$filetype = "babesiosisrep";
			$res['2'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->babesiosisrep);
			$this->babesiosisrep = null;
			$this->resetValidation();
			$this->hideBabesiosisrep = false;
		}
		
		if($this->endoparasitrep != null)
      {
			$filetype = "endoparasitrep";
			$res['3'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->endoparasitrep);
			$this->endoparasitrep = null;
			$this->resetValidation();
			$this->hideEndoparasitrep = false;
		}
		
		if($this->skinscraprep != null)
      {
			$filetype = "skinscraprep";
			$res['4'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->skinscraprep);
			$this->skinscraprep = null;
			$this->resetValidation();
			$this->hideSkinscraprep = false;
		}
		
		if($this->tetanusrep != null)
      {
			$filetype = "tetanusrep";
			$res['5'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->tetanusrep);
			$this->tetanusrep = null;
			$this->resetValidation();
			$this->hideTetanusrep = false;
		}

		if($this->rabiesrep != null)
      {
			$filetype = "rabiesrep";
			$res['6'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->rabiesrep);
			$this->rabiesrep = null;
			$this->resetValidation();
			$this->hideRabiesrep = false;
		}

		if($this->otherrep != null)
      {
			$filetype = "otherrep";
			$res['7'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->otherrep);
			$this->otherrep = null;
			$this->resetValidation();
			$this->hideOtherrep = false;
		}
		
		if($this->hematologyrep != null)
      {
			$filetype = "hematologyrep";
			$res['8'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->hematologyrep);
			$this->hematologyrep = null;
			$this->resetValidation();
			$this->hideHematologyrep = false;
		}
		
		if($this->lftrftrep != null)
      {
			$filetype = "lftrftrep";
			$res['9'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->lftrftrep);
			$this->lftrftrep != null;
			$this->resetValidation();
			$this->hideLftrftrep = false;
		}
		
		if($this->other2rep != null)
      {
			$filetype = "other2rep";
			$res['10'] = $this->uploadSoundnessCertFiles($this->certSound_id, $this->goat_id, $filetype, $this->other2rep);
			$this->other2rep = null;
			$this->resetValidation();
			$this->hideOther2rep = false;
		}
		
		$this->resetReportsPart();
		$this->showSoundPartForm = false;
		//dd($res);
		
	}
	
	public function updatedTrypanosomrep()
   {
      $this->validate([
         'trypanosomrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'trypanosomrep' => 'The :attribute must be pdf only.'
		],
		[
			'trypanosomrep' => 'Trypanosomasis Report'
		]);
   }

	public function updatedBabesiosisrep()
   {
      $this->validate([
         'babesiosisrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'babesiosisrep' => 'The :attribute must be pdf only.'
		],
		[
			'babesiosisrep' => 'Babesiosis Report'
		]);
   }

	public function updatedEndoparasitrep()
   {
      $this->validate([
         'endoparasitrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'endoparasitrep' => 'The :attribute must be pdf only.'
		],
		[
			'endoparasitrep' => 'Endo Parasite Report'
		]);
   }

	public function updatedSkinscraprep()
   {
      $this->validate([
         'skinscraprep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'skinscraprep' => 'The :attribute must be pdf only.'
		],
		[
			'skinscraprep' => 'Skin Scrap-test Report'
		]);
   }

	public function updatedTetanusrep()
   {
      $this->validate([
         'tetanusrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'tetanusrep' => 'The :attribute must be pdf only.'
		],
		[
			'tetanusrep' => 'Tetanus Report'
		]);
   }

	public function updatedRabiesrep()
   {
      $this->validate([
         'rabiesrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'rabiesrep' => 'The :attribute must be pdf only.'
		],
		[
			'rabiesrep' => 'Rabies Report'
		]);
   }

	public function updatedOtherrep()
   {
      $this->validate([
         'otherrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'otherrep' => 'The :attribute must be pdf only.'
		],
		[
			'otherrep' => 'Any Other Report'
		]);
   }

	public function updatedHematologyrep()
   {
      $this->validate([
         'hematologyrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'hematologyrep' => 'The :attribute must be pdf only.'
		],
		[
			'hematologyrep' => 'Hematology Report'
		]);
   }

	public function updatedLftrftrep()
   {
      $this->validate([
         'lftrftrep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'lftrftrep' => 'The :attribute must be pdf only.'
		],
		[
			'lftrftrep' => 'LFT - RFT Report'
		]);
   }

	public function updatedOther2rep()
   {
      $this->validate([
         'other2rep' => 'required|mimes:pdf|max:2028', // 1MB Max
      ],
		[
			'other2rep' => 'The :attribute must be pdf only.'
		],
		[
			'other2rep' => 'Any Other Reports'
		]);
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
	
	
	public function resetSndCertForm()
	{
		$this->bilatsym_handn = null;
		$this->bilatsym_body = null;
		$this->bilatsym_height = null;
		$this->eyes_symmetry = null;
		$this->eyes_reflexes = null;
		$this->eyes_lids = null;
		$this->eyes_mucmemb = null;
		$this->eyes_cornea = null;
		$this->mouth_lips = null;
		$this->mouth_tongue = null;
		$this->mouth_teeth = null;
		$this->mouth_gums = null;
		$this->mouth_mucmemb = null;
		$this->mouth_odour = null;
		$this->mouth_bite = null;
		$this->nasal_symmetry = null;
		$this->nasal_airflow = null;
		$this->nasal_odour = null;
		$this->nasal_mucmemb = null;
		$this->nasal_exudate = null;
		$this->plt_palpat = null;
		$this->plt_coughind = null;
		$this->plt_aucurest = null;
		$this->plt_aucuexer = null;
		$this->cardvas_palpat = null;
		$this->cardvas_auscrest = null;
		$this->cardvas_auscexer = null;
		$this->percuss_ion = null;
		$this->percuss_auscrest = null;
		$this->percuss_auscexer = null;
		$this->percuss_resprate = null;
		$this->digest_percuss = null;
		$this->digest_auscrest = null;
		$this->digest_inspdung = null;
		$this->genuri_external = null;
		$this->genuri_inspalp = null;
		$this->integu_ment = null;
		$this->mucoskelt_vc_symm = null;
		$this->mucoskelt_vc_palp = null;
		$this->mucoskelt_vc_manip = null;
		$this->mucoskelt_limb_symm = null;
		$this->mucoskelt_limb_palp = null;
		$this->mucoskelt_limb_manip = null;
		$this->mucoskelt_gait_symm = null;
		$this->mucoskelt_gait_fmhs = null;
		$this->mucoskelt_gait_onss = null;		
		$this->mucoskelt_gait_onsway = null;
		$this->mucoskelt_gait_tbw = null;
		$this->vices_cwdso = null;		
		$this->vices_stabman = null;
		$this->vices_fldman = null;		
		$this->nervsys_norm = null;
		$this->nervsys_detail = null;			
		$this->hoofhealt_overgrown = null;
		$this->hoofhealt_normal = null;					
		$this->hoofhealt_wounded = null;	
		$this->other_cond = null;
		$this->trypanosom = null;
		$this->babesiosis = null;
		$this->endo_parasites = null;
		$this->scrapping_test = null;
		$this->tetanus_vacc = null;
		$this->tetanus_vacc_date = null;
		$this->rabies_vacc = null;
		$this->rabies_vacc_date = null;
		$this->other_specify = null;
		$this->other_specify_date = null;
		$this->hematology_test = null;
		$this->lft_renft = null;
		$this->other_info = null;
	}
	
	public function resetReportsPart()
	{
		$this->trypanosomrep = null;
		$this->babesiosisrep = null;
		$this->endoparasitrep = null;
		$this->skinscraprep = null;
		$this->tetanusrep = null;
		$this->rabiesrep = null;
		$this->otherrep = null;
		$this->hematologyrep = null;
		$this->lftrftrep = null;
		$this->other2rep = null;
	}
	
	public function viewSoundCertPartA()
	{
		$this->showSoundCertTable = true;
		// always true for all forms.
		
		//panel openings
		$this->showRepTableA = true;
		$this->showRepTableB = false;
		$this->showRepTableC = false;
		$this->showRepTableD = false;
		$this->showRepTableE = false;
		$this->showRepTableF = false;
		$this->showRepTableG = false;
		//dd("reached");
	}
	
	public function viewSoundCertPartB()
	{
		$this->showSoundCertTable = true;
		// always true for all forms.
		
		//panel openings
		$this->showRepTableA = false;
		$this->showRepTableB = true;
		$this->showRepTableC = false;
		$this->showRepTableD = false;
		$this->showRepTableE = false;
		$this->showRepTableF = false;
		$this->showRepTableG = false;
		//dd("reached");
	}
	
	public function viewSoundCertPartC()
	{
		$this->showSoundCertTable = true;
		// always true for all forms.
		
		//panel openings
		$this->showRepTableA = false;
		$this->showRepTableB = false;
		$this->showRepTableC = true;
		$this->showRepTableD = false;
		$this->showRepTableE = false;
		$this->showRepTableF = false;
		$this->showRepTableG = false;
		//dd("reached");
	}
	
	public function viewSoundCertPartD()
	{
		$this->showSoundCertTable = true;
		// always true for all forms.
		
		//panel openings
		$this->showRepTableA = false;
		$this->showRepTableB = false;
		$this->showRepTableC = false;
		$this->showRepTableD = true;
		$this->showRepTableE = false;
		$this->showRepTableF = false;
		$this->showRepTableG = false;
		//dd("reached");
	}
	
	public function viewSoundCertPartE()
	{
		$this->showSoundCertTable = true;
		// always true for all forms.
		
		//panel openings
		$this->showRepTableA = false;
		$this->showRepTableB = false;
		$this->showRepTableC = false;
		$this->showRepTableD = false;
		$this->showRepTableE = true;
		$this->showRepTableF = false;
		$this->showRepTableG = false;
		//dd("reached");
	}
	
	public function viewSoundCertPartF()
	{
		$this->showSoundCertTable = true;
		// always true for all forms.
		
		//panel openings
		$this->showRepTableA = false;
		$this->showRepTableB = false;
		$this->showRepTableC = false;
		$this->showRepTableD = false;
		$this->showRepTableE = false;
		$this->showRepTableF = true;
		//$this->showRepTableG = false;
		//dd("reached");
	}
}
