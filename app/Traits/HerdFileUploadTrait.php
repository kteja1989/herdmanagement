<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\Adminreport;
use App\Models\Goat;
use App\Models\Mugshot;
use App\Models\Herd;
use App\Models\Health;
use App\Models\Goathealth;
use App\Models\Exitedgoat;
use App\Models\Facilityfile;
use App\Models\Goatfile;
use App\Models\Sop;


use App\Models\Sopfile;
use App\Models\Soundcert;

use DateTime;

use App\Traits\Base;


trait HerdFileUploadTrait
{
    
    use Base;
    
    public function uploadHerdFiles($id, $filetype, $goatFiles)
    {
        
        //collectable information
        // 1. Extensions allowed
        // 2. size allowed per picture
        // 3. director
        // 4. desitnation path
        // 
        // return value
        // 1. filename saved.
        
        foreach ($goatFiles as $key => $value)
        {
            // allowed extensions images and for files
            
            $oFilename = $value->getClientOriginalName();
            $origExt = $value->getClientOriginalExtension();
        
            switch ($filetype) {
                
              case "selfie":
                    $allowedExts = ['jpeg', 'jpg'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "goats/selfie/".$id."/";
                break;
                
                case "health":
                    $allowedExts = ['jpeg', 'jpg'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "goats/health/".$id."/";
                break;
                
                case "docs":
                    $allowedExts = ['pdf', 'xls', 'xlsx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "goats/docs/".$id."/";
                break;
                
                case "sops":
                    $allowedExts = ['pdf', 'xls', 'xlsx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/sops/".$id."/";
                break;
                
					 case "sndcert":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/soundcerts/"."goat_".$id."/";
                break;
					 
					 case "purchrec":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/purchrecords/".$id."/";
                break;
					 
					 case "stockconsumprec":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/stockconsumptionrecord/".$id."/";
                break;
					 
					 case "prepurchrec":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/prepurchrecords/".$id."/";
                break;
					 
					 case "medissurec":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/medissurecord/".$id."/";
                break;
					 
					 case "fitcert":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/fitnesscert/".$id."/";
                break;
					 
					 case "quarsumrep":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/quarsumreport/".$id."/";
                break;
					 
					 case "anidisprec":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/animaldisprec/".$id."/";
                break;
					 
					 case "quareg":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/quaregister/".$id."/";
                break;
					 
					 case "feedreg":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/feedregister/".$id."/";
                break;
					 
					 case "medstock":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/medstockrecord/".$id."/";
                break;
					 
					 case "rehab":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/rehabapp/".$id."/";
                break;
					 
					 case "ngo":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/ngo/".$id."/";
                break;
					 
					 case "defib":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/defib/".$id."/";
                break;
					 
					 case "logbook":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/plasmalog/".$id."/";
                break;
					 
					 case "postmort":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/postmortem/".$id."/";
                break;
					 
					 case "carcass":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/carcassburial/".$id."/";
                break;
					 
					 case "annhealth":
                    $allowedExts = ['pdf', 'doc', 'docx'];
                    $check = in_array($origExt, $allowedExts);
                    $folder = "public/annhealthprod/".$id."/";
                break;
					 
              default:
                $check = false;
            }
        
            $destPath = $folder;
            
            //for testing, in reality, pass on the user's folder name fromm DB.
    
            if($check)
            {

					$code10 = $this->generateCode(10);
					$fileName = $code10."_".$id.".".$origExt;
					$fxt[$key] = $value->storeAs($destPath, $fileName);

					if($filetype == "selfie" || $filetype == "health")
					{
					  //now store the filename in db Mugshot
					  $nImage = new Mugshot();
					  $nImage->goat_id = $id;
					  $nImage->user_id = Auth::user()->id;
					  $nImage->user_name = Auth::user()->name;
					  $nImage->date_uploaded = date('Y-m-d');
					  $nImage->path = $destPath;
					  $nImage->image = $fileName;
					  $nImage->notes = "none";
					  $nImage->save();
					  
					  $result['imgmsg'] = "Message: Image Upload Successful";
					  $result['imgstatus'] = true;
					}

					if($filetype == "docs")
					{
					  //now store the filename in db Mugshot
					  if($id == 3)
					  {
							$nFile = new Facilityfile();
							$nFile->dept_id = $id;
					  }
					  else {
							$nFile = new Goatfile();
							$nFile->goat_id = $id;
					  }
					  
					  $nFile->user_id = Auth::user()->id;
					  $nFile->user_name = Auth::user()->name;
					  $nFile->date_uploaded = date('Y-m-d');
					  $nFile->path = $destPath;
					  $nFile->filename = $fileName;
					  $nFile->notes = "none";
					  $nFile->save();
					  
					  $result['docmsg'] = "Message: Document Upload Successful";
					  $result['docstatus'] = true;
					}

					if($filetype == "sops")
					{
					  // no separate db entry for SOPs as of now
					  /*
					  $nFile = new Sopfile();
					  
					  $nFile->dept_id = 3;
					  $nFile->user_id = Auth::user()->id;
					  $nFile->user_name = Auth::user()->name;
					  $nFile->date_uploaded = date('Y-m-d');
					  $nFile->path = $destPath;
					  $nFile->filename = $fileName;
					  $nFile->notes = "none";
					  $nFile->save();

					  $input['dept_id'] = 3;
					  $input['user_id'] = Auth::user()->id;
					  $input['user_name'] = Auth::user()->name;
					  $input['date_uploaded'] = date('Y-m-d');
					  $input['path'] = $destPath;
					  $input['filename'] = $fileName;
					  $input['notes'] = "none";
					  
					  $result = Sopfile::updateOrCreate($input);
					  */
					  
					  $res = Sop::where('sop_id', $id)->update([
								 'path' => $destPath,
								 'filename' => $fileName
								 ]);

					  $result['docstatus'] = true;
					}

					if($filetype == "sndcert")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
									 'folder' => $destPath,
									 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "purchrec")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "stockconsumprec")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "prepurchrec")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "medissurec")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "fitcert")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "quarsumrep")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "anidisprec")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "quareg")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "feedreg")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "medstock")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "rehab")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "ngo")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "defib")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "logbook")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "postmort")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "carcass")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
					
					if($filetype == "annhealth")
					{
						$res = Adminreport::where('adminreport_id', $id)->update([
								 'folder' => $destPath,
								 'filename' => $fileName
								 ]);
						$result['docstatus'] = true;
					}
            }
            else {
                $result['message'] = "Message: File types must be as indicated";
                $result['status'] = false;
            }
        
        }
        return $result;
    }
	 
	public function uploadSoundnessCertFiles($certSound_id, $goat_id, $filetype, $goatFiles)
	{ 
		$folder = "public/soundcerts/"."goat_".$goat_id."/";
		$code10 = $this->generateCode(10);
		
		// allowed extensions images and for files
		foreach($goatFiles as $key => $val)
		{
			$oFilename = $val->getClientOriginalName();
			$origExt = $val->getClientOriginalExtension();
			$fileName = $goat_id."_".$filetype."_".$code10.".".$origExt;
			$fxt = $val->storeAs($folder, $fileName);
		}

		//after successful upload of files, store file names in the
		//db table.
		
		$data['folder'] = $folder;
		
		switch ($filetype) {

			case "trypanosomrep":
			  $data['trypanosomrep'] = $fileName;
			break;

			case "babesiosisrep":
			  $data['babesiosisrep'] = $fileName;
			break;

			case "endoparasitrep":
				$data['endoparasitrep'] = $fileName;
			break;

			case "skinscraprep":
				$data['skinscraprep'] = $fileName;
			break;

			case "tetanusrep":
			  $data['tetanusrep'] = $fileName;
			break;

			case "rabiesrep":
			  $data['rabiesrep'] = $fileName;
			break;

			case "otherrep":
				$data['otherrep'] = $fileName;
			break;

			case "hematologyrep":
				$data['hematologyrep'] = $fileName;
			break;

			case "lftrftrep":
			  $data['lftrftrep'] = $fileName;
			break;

			case "other2rep":
			 $data['other2rep'] = $fileName;
			break;
			
			default:
			$data = [];
		}
		
		$res = Soundcert::where('soundcert_id', $certSound_id)->update($data);
		
		return $res;		
	}
}