<?php

namespace App\Http\Livewire\Goats;

use Livewire\Component;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

use App\Models\User;
use App\Models\Herd;
use App\Models\Herdassent;

use App\Traits\Base;
use App\Traits\ActiveUsers;
use App\Traits\HerdQueries;

class HerdAssignment extends Component
{
	use Base;
	use ActiveUsers;
	use HerdQueries;
	
	//variables
	public $tdsw = [], $users, $curUser, $activeHerds, $herdCount;
	public $userHerdDate = [], $user_id = [], $herd_id = [], $validity_ = [];
	public $herdsYes = [], $herdsNo = [], $asHerd = [];
	
	public function render()
	{
		if( Auth::user()->hasAnyRole(['herdmanager']) )
		{
			$this->activeHerds = Herd::all();
		
			$this->asHerd = $this->herdAssignments();
		
			return view('livewire.goats.herd-assignment');
		}
		else {
			return view('livewire.permError');
		}
		
	}
	
	public function updateHerdAssignment()
	{
		$validatedData = $this->validate(
		[   
			'validity_' => 'required|array|min:1',
		],
		[
			'validity_.required'  => 'Alert: The :attribute cannot be empty.',
			'validity_.validity_' => 'Alert: The :attribute must be number only.',
		],
		[
			'validity_' => 'Valid Date'
			
		]);
		
		dd("reached", $this->validity_);
		
		
	}
	
///////////////////////////////////////////////
}
