<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
//use Illuminate\Support\Facades\Storage;

use App\Models\Herd;
use App\Models\Herdassent;

//use File;
use App\Traits\Base;

trait HerdQueries
{
	use Base;
		
	public function allHerds()
	{
		return Herd::all();
	}
		
	public function herdById($id)
	{
		return Herd::where('herd_id', $id)->first();
	}
		
	public function allHerdsAndUsers()
	{
		return Herdassent::with('users')->with('herd')->get();	
	}

	public function allowedHerdIds()
	{
		return Herdassent::where('allowed_id', Auth::id())
					->where('end_date', '>=', date('Y-m-d'))
					->where('status', 'active')
					->pluck('herd_id')->toArray();
	}
	
	public function allowedHerds()
	{
		return Herdassent::with('herd')
					->where('allowed_id', Auth::id())
					->where('end_date', '>=', date('Y-m-d'))
					->where('status', 'active')
					->get();
			
	}
		
	public function checkAllowedHerd($id)
	{
		$res = Herdassent::where('herd_id', $id)
							->where('allowed_id', Auth::id())
							->where('end_date', '>=', date('Y-m-d'))
							->where('status', 'active')
							->get();

		if( count($res) >= 1 )
		{
			return true;
		}
		else {
			return false;
		}
	}
	
	public function fetchHerdPermDates($herd_id, $user_id)
	{
		$res = Herdassent::where('herd_id', $herd_id)
							->where('allowed_id', $user_id)
							->where('end_date', '>=', date('Y-m-d'))
							->where('status', 'active')
							->get();

		if( count($res) >= 1 )
		{
			return $res;
		}
		else {
			return null;
		}
	}
	

	
}