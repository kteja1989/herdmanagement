<?php

namespace App\Http\Livewire\Common\Inventory;

use Livewire\Component;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

//Research Projects

//models
use App\Models\Categories;
use App\Models\Consumption;
use App\Models\Products;
use App\Models\Repository;
use App\Models\Supplier;
use App\Models\Units;
use App\Models\User;

//Traits
use App\Traits\Base;
use Livewire\WithFileUploads;
use Validator;

//
use File;

class ReplenishmentReview extends Component
{
	public $panel_title;
	
	public function render()
	{
		$this->panel_title = "Replenishment Review";
		
		return view('livewire.common.inventory.replenishment-review');
		
	}
}