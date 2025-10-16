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

class ManageInventory extends Component
{
	use Base;
	use WithFileUploads;
	
	//models
	public $repositories;
	public $categories;
	public $units;
	public $suppliers;
	
	//common panel titles
	public $panel_title = "Select Action";
	
	//Fine chem form variables
	public $packMarkCode, $category_id, $catalog_number, $item_desc;
	public $source_desc, $pack_size, $unit_desc1, $unit_desc2, $number_packs;
	public $container_id, $rack_shelf, $box_sack, $location_code, $note_remark;
	public $batchCode, $dateMFD, $dateExpiry;
	
	//project info
	public $allActiveResProjects = [], $resproj_id;
	
	//Bulk chem form variables
	public $sampCode, $catalogNumber, $itemDesc, $consumRemark;
	public $category_name, $unit_id, $vendor_name, $units_desc;
	public $open_status, $status_date, $quantity_left, $full_empty;
	
	//consumption form inputs
	public $prodResult, $expt_id, $expt_date, $consumed, $notes_ifany;
	
	//new category
	public $newCategory, $newCatDesc;
	
	//panels
	public $viewFineChemForm = false;
	public $viewConsumptionForm = false;
	public $viewNewCategoryForm = false;
		
	//public $viewSearchForm = false;
	public $fullInventoryTable = true;
	public $showConsumptionUpdate = false;
	public $fullInventorySearchTable = false;
	
	//searchable
	public $value, $selectReply, $pack_mark_code;
	
	//listeners
	protected $listeners = [
        'itemSelected' => 'selectedItem',
        'refreshComponent' => '$refresh'
   ];
	
	///////////////////////////////////////////////////
	
	public function render()
	{
		return view('livewire.common.inventory.manage-inventory');
	}
	
	
	public function inventoryFormView()
	{
		$this->packMarkCode = $this->generateCode(6);
		$this->categories = Categories::all();
		$this->repositories = Repository::all();
		$this->units = Units::all();
		$this->suppliers = Supplier::all();
		//$this->allActiveResProjects = $this->allResProjects();
		//dd($this->allActiveResProjects);
		$this->panel_title = "Add To Inventory";
		// panel openings
		$this->resetInventoryForm();
		$this->viewConsumptionForm = false;
		$this->viewFineChemForm = true;
		$this->fullInventoryTable = true;
		$this->viewNewCategoryForm = false;
		$this->fullInventorySearchTable = false;
	}
	
	public function postProductInfo()
	{
		//dump all validations

		for($i = 0; $i < $this->number_packs; $i++)
		{	
			$nprod = new Products();
			$nprod->pack_mark_code = $this->generateCode(6);
			$nprod->category_id = $this->category_id;
			$nprod->resproject_id = $this->resproj_id;
			$nprod->catalog_id = $this->catalog_number;
			$nprod->name = $this->item_desc;
			
			$nprod->pack_size = $this->pack_size;
			$nprod->unit_id = $this->unit_desc;
			$nprod->num_packs = $this->number_packs;
			
			$nprod->mfd_date = $this->dateMFD;
			$nprod->batch_code = $this->batchCode;
			$nprod->expiry_date = $this->dateExpiry;

			$nprod->supplier_id = $this->source_desc;			
			$nprod->status_open_unopened = 1; // 1 is unopened, 0 is opened
			$nprod->status_date = date('Y-m-d');
			$nprod->quantity_left = $this->pack_size;
			$nprod->full_empty = 1;  // 1 is full , 0 is empty
			
			$nprod->storage_container_id = $this->container_id;
			$nprod->shelf_rack_id = $this->rack_shelf;
			$nprod->box_id = $this->box_sack;
			$nprod->box_position_id = $this->location_code;
			if($this->box_sack == null || $this->location_code == null)
			{
				$nprod->open_storage = 1;  // 1 is kept in open
			}else {
				$nprod->open_storage = 0;  // 0 is in a box or some enclosed
			}
			
			$nprod->enteredby_id = Auth::id();
			$nprod->date_entered = date('Y-m-d');
			$nprod->notes = $this->note_remark;
			//dd($this->number_packs, $nprod);
			$nprod->save();
		}
		
		$this->resetInventoryForm();
		$this->viewFineChemForm = false;
	}
	
	private function resetInventoryForm()
	{
		//$this->panel_title = "Select Action";
		$this->category_id = null;
		$this->resproj_id = null;
		$this->catalog_number = null;
		$this->item_desc = null;
		$this->pack_size = null;
		$this->unit_desc = null;
		$this->number_packs = null;
		$this->dateMFD = null;
		$this->batchCode = null;
		$this->dateExpiry = null;
		$this->source_desc = null;
		$this->container_id = null;
		$this->rack_shelf = null;
		$this->box_sack = null;
		$this->location_code = null;
		$this->note_remark = null;
	}
	///////////////////////////////////////////////
	public function consumptionFormView()
	{
		//reset forms all
		$this->resetInventoryForm();
		$this->resetConsumptionDetail();
		
		//set title
		$this->panel_title = "Update Consumption";
		
		//close all other views
		$this->viewFineChemForm = false;
		$this->fullInventoryTable = false;
		$this->fullInventorySearchTable = true;
		$this->viewNewCategoryForm = false;
		
		//open only relevant view
		if($this->sampCode = null || $this->sampCode = "")
		{
			$this->viewConsumptionForm = false;
			$this->showConsumptionUpdate = false;
		}
	}
	///////////////////////////////////////////////

	///////////////////////////////////////////////
	public function updatedSampCode()
	{
		//dd($this->sampCode);
	}
	public function updatedCatalogNumber()
	{
		//dd($this->catalogNumber);
	}
	
	public function updatedItemDesc()
	{
		//dd($this->itemDesc);
	}
	
	public function selectedItem($params)
	{
		$this->sampCode = $params['pack_mark_code'];
		
		$res = Products::with('categories')
								->with('units')
								->with('vendor')
								->where('pack_mark_code', $params['pack_mark_code'])
								->first();
		$this->catalogNumber = $res->catalog_id;
		$this->itemDesc = $res->name;
		$this->catalogNumber = $res->catalog_id;
		$this->category_name = $res->categories->name;
		$this->vendor_name = $res->vendor->name;
		$this->unit_desc1 = $res->units->symbol;
		$this->unit_desc2 = $res->units->symbol_add;
		$this->open_status  = $res->status_open_unopened;
		$this->status_date  = $res->status_date;
		$this->quantity_left  = $res->quantity_left;
		$this->full_empty  = $res->full_empty;
		
		$this->prodResult = $res;
		
		$this->viewConsumptionForm = true;
		$this->showConsumptionUpdate = true;

	}
	
	public function postConsumptionInfo()
	{	
		//create object for storage
		$newConsumption = new Consumption();
		$newConsumption->pack_mark_code = $this->sampCode;
		$newConsumption->user_id = Auth::user()->id;
		$newConsumption->date_used = date('Y-m-d');
		$newConsumption->product_id = $this->prodResult->product_id;
		//get unit_id
		$newConsumption->unit_id = $this->prodResult->unit_id;
		$newConsumption->quantity_consumed = $this->consumed;
		//get Expt date
		$newConsumption->experiment_id = $this->expt_id;
		$newConsumption->experiment_date = $this->expt_date;
		$newConsumption->notes = $this->notes_ifany;
		//dd($newConsumption);
		$newConsumption->save();
		
		//now reduce the quantity in products table
		$cProd = Products::where('pack_mark_code', $this->sampCode)->first();
		$final = $cProd->quantity_left - $this->consumed;
		
		if( $final < $cProd->pack_size )
		{
			$cProd->status_open_unopened = 0;
		}
		
		$cProd->status_date = $this->expt_date;
		
		//ensure itis not negative, 
		//it must be unsigned
		if($final < 0 )
		{
			$final = 0;
		}
		
		$cProd->quantity_left = $final;
		//dd($newConsumption, $final, $cProd);
		$cProd->save();
		
		//now clear the form
		$this->resetConsumptionDetail();
	}
	
	public function resetConsumptionDetail()
	{		
		//$this->panel_title = "Select Action";
		$this->packMarkCode = null;
		$this->sampCode = null;
		$this->category_name = null;
		$this->vendor_name = null;
		$this->catalogNumber = null;
		$this->itemDesc = null;
		$this->open_status = null;
		$this->status_date = null;
		$this->unit_desc1 = null;
		$this->unit_desc2 = null;
		$this->quantity_left = null;
		$this->consumed = null;
		$this->expt_id = null;
		$this->expt_date = null;
		$this->notes_ifany = null;
		$this->showConsumptionUpdate = false;
	}

	///////////////////////////////////////////////
	public function searchFormView()
	{
		//dd("Reached search window");
		
	}
	
	public function showNewCategoryCreation()
	{
		$this->fullInventoryTable = false;
		$this->fullInventorySearchTable = false;
		
		
		//dd("reached");
		$this->viewNewCategoryForm = true;
	}
	
	public function postNewCategoryInfo()
	{
		
		$validatedData = $this->validate(
		[
		  'newCategory' => 'required|alpha_num',
		  'newCatDesc'	 => 'required|string|regex:/^[A-Za-z0-9-,_. ]+$/',
		],
		[
			'newCategory.required'	=> 'The :attribute required',
			'newCategory.newCategory'	=> 'The :attribute must alpha numeric characters only',
			
			'newCatDesc.required'	=> 'The :attribute required',
			'newCatDesc.newCatDesc'	=> 'The :attribute must alpha numeric characters only',
		],
		[
		  'newCategory' => 'New Category',
		  'newCatDesc'  => 'New Category Description'
		]);
		
		$newCat = new Categories();
		$newCat->name = $this->newCategory;
		$newCat->description = $this->newCatDesc;
		//dd($newCat);
		$newCat->save();
		$newCat = null;
		$this->categories = Categories::all();
		$this->resetNewCategoryForm();
		
		$this->fullInventoryTable = true;
		$this->fullInventorySearchTable = false;
		$this->viewNewCategoryForm = false;
	}
	
	public function resetNewCategoryForm()
	{
		$this->newCategory = null;
		$this->newCatDesc = null;
	}
}

