<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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

class HerdAssignController extends Controller
{
	use Base;
	use ActiveUsers;
	use HerdQueries;
	
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
   {
		if( Auth::user()->hasAnyRole(['herdmanager']) )
		{
			//$tdsw = $this->herdsGroupUsers();

			//$curUser = User::where('role','<>', ['bestadmin'])->get();
		
			$activeHerds = Herd::all();
		
			$asHerd = $this->herdAssignments();
		
			return view('organize.herd-assignment')
						->with([ 'asHerd'=>$asHerd,
									'activeHerds' => $activeHerds]);
		}
		else {
			return view('livewire.permError');
		}
   }

   /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
	public function create()
	{
	  //
	}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		//Validate name and permissions field

		$input = $request->all();

		$result = $this->processGroupUserUpdate($input);

		$msg = "Users added to group and projects assigned";
		return redirect()->action([HerdAssignController::class, 'index'])
								->with('flash_message', $msg);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)
   {
        //
   }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   public function destroy($id)
   {
       //
   }

////////////////////////////////////////	 	 
	 
	 
	 
	 
	 
	 
	 
}
