<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use DateTime;
use App\Models\User;
use App\Models\Herd;
use App\Models\Herdassent;

use App\Traits\HerdQueries;

trait ActiveUsers
{
	use HerdQueries;
	
	public function activeUsers ()
	{
		return User::where('role','<>', 'supadmin')
					->get()
					->sortBy('role');
	}

		/**
     * Check file validity and move to uploads folder
     *
     * @param Symfony\Component\HttpFoundation\File\UploadedFile $file
     * @return boolean
     */

	public function herdsGroupUsers()
	{
		//first get list of group members
		$lo = array(); 
		$lm = array(); 
		$lx = array();

		$gM = $this->groupMembers();

		foreach($gM as $val)
		{
			$lo['member_id'] = $val->id;
			$lo['name'] = $val->name;
			
			//do a query in assents table and get project info
			$herd = Herdassent::with('herd')->where('allowed_id', $val->id)->get();

			if(count($herd) > 0) 
			{
				foreach($herd as $row)
				{
					$lx['title'] = "Herd-".$row->herd_id." : ".$row->herd->description;
					$lx['proj_end_date'] = $row->end_date;
					$lx['tenure_start_date'] = $row->start_date;
					$lx['tenure_end_date'] = $row->end_date;
					$lx['tenure_status'] = $row->status;
					array_push($lo, $lx);
					unset($lx);
				}

				array_push($lm, $lo);
				unset($lo);
			}
		}
		//dd($lm);
		return $lm;
	}

	//add expiry dates to query
	public function groupMembers()
	{
		return User::where('role', '<>','bestadmin')->get();
		//dd($usersx);
		// group based retrieval
		//return Group::with('member')->where('pi_id', Auth::id())->get();
	}
	
	public function herdAssignments()
	{
		//first get list of group members
		$lo = array(); 
		$lm = array(); 
		$lx = array();

		$gM = $this->groupMembers();

		foreach($gM as $val)
		{
			$lo['member_id'] = $val->id;
			$lo['name'] = $val->name;
			
			//do a query in assents table and get project info
			$herd = Herd::all();
			
			if(count($herd) > 0) 
			{
				foreach($herd as $row)
				{
					//now check whether the user has permission or not
					$lx['herd_id'] = $row->herd_id;
					$lx['title'] = "Herd-".$row->herd_id." : ".$row->description;
					
					$perm = $this->fetchHerdPermDates($row->herd_id, $val->id);
					
					$lx['title'] = $this->truncateString($lx['title'], 8); 					
					
					if($perm != null)
					{
						foreach($perm as $valx)
						{
							$lx['tenure_start_date'] = $valx->start_date;
							$lx['tenure_end_date'] = $valx->end_date;
							$lx['tenure_status'] = $valx->status;
						}
						$lx['allowed'] = "yes";
						array_push($lo, $lx);
						unset($lx);
					}
					else {
						$lx['tenure_start_date'] = null;
						$lx['tenure_end_date'] = null;
						$lx['tenure_status'] = null;
						$lx['allowed'] = "no";
						array_push($lo, $lx);
						unset($lx);
					}
				}
				array_push($lm, $lo);
				unset($lo);
			}
		}
		//dd($lm);
		return $lm;
	}


	private function truncateString($phrase, $max_words) 
	{
		$phrase_array = explode(' ',$phrase);
		
		if(count($phrase_array) > $max_words && $max_words > 0)
			$phrase = implode(' ',array_slice($phrase_array, 0, $max_words)).' ...';
		return $phrase;
	}

	/**
     * Check file validity and move to uploads folder
     *
     * @param Symfony\Component\HttpFoundation\File\UploadedFile $file
     * @return boolean
     */
	public function addPiGroupMember($input)
	{
		//first check if he is already a member of this

		$qr = Group::where('pi_id', $input['pi_id'])
									->where('member_id', $input['group_user_id'])
									->count();
		if($qr == 0)
		{
			$newMember = new Group();

			$newMember->pi_id = $input['pi_id'];
			$newMember->member_id = $input['group_user_id'];
			$newMember->save();
			//now change the user status in users table to
			//$userRoleUpdate = User::find($input['group_user_id']);
			//$userRoleUpdate->role = "researcher";
			//$userRoleUpdate->save();
			return true;
		}
		else {
			//this means user is already
			// a member of the group
			return false;
		}
	}

	public function processGroupUserUpdate($input)
	{
		//unset unwanted stuff from the array
		unset($input['_token']);

		//safe keeping of the input
		$nbx = $input;
		
		//remove null values
		foreach($input as $key => $val)
		{
			if($val == null)
			{
				unset($input[$key]);
			}
		}

		//next clean-up the input tags coming
		//from formd fields.

		$te1 = array();
		$te2 = array();
		$fin = array();
		
		foreach($input as $key => $val)
		{
			if (substr($key, 0, 3) === 'val')
			{
				$vx = str_replace("validity_", '', $key);
				$te1[$vx] = $val;
			}
		}

		// now prepare the data for db assent.
		$te3= array();
		
		foreach($te1 as $key => $val)
		{
			$xdf  = explode('_', $key);
			$fin['herd_id'] = intval($xdf[1]);
			$fin['allowed_id'] = intval($xdf[0]);
			$fin['start_date'] = date('Y-m-d');
			$fin['end_date'] = $val;

			$fin['status'] = "active";
			array_push($te3, $fin);
			$fin = array();
		}
		
		//first check whether the valid date is ealier than project
		//end date or not. if later ignore.
		//now loop through the $te3 and add to the db through the trait
		//prepare to give assent to the project.
		foreach($te3 as $row)
		{
			$res = $this->addMemberToProject($row);
		}

		return true;
	}

	/**
     * Check file validity and move to uploads folder
     *
     * @param Symfony\Component\HttpFoundation\File\UploadedFile $file
     * @return boolean
     */
    public function addMemberToProject($input)
    {
      //first check if he is already a member of this
      $resx = Herdassent::where('herd_id', $input['herd_id'] )
      							->where('allowed_id', $input['allowed_id'])
      							->get();
									
		$matchThese = ['herd_id'=> $input['herd_id'],'allowed_id'=>$input['allowed_id'] ];
		Herdassent::updateOrCreate($matchThese,
							['start_date'=>$input['start_date'], 
							'end_date'=> $input['end_date'], 
							'status'=>$input['status'] ]);
      return true;
   }


}
