<?php

namespace App\Http\Livewire\Common\Inventory;

use Livewire\Component;

use App\Models\Products;
use App\Models\Categories;
use App\Models\Reagents;
use App\Models\User;

use Illuminate\Support\Str;
use Mediconesystems\LivewireDatatables\Column;
use Mediconesystems\LivewireDatatables\NumberColumn;
use Mediconesystems\LivewireDatatables\DateColumn;
use Mediconesystems\LivewireDatatables\Http\Livewire\LivewireDatatable;

class ReagentSearch extends LivewireDatatable
{
	public $model = Reagents::class;
	
	public $reagent_id, $value;
	
   public function columns()
   {
		return [
			//Column::name('category_id')
			//	->label('Category ID')
			//	->filterable($this->categories->name),
			Column::callback(['reagent_id'], function ($reagent_id) {
            return view('livewire.common.reagents.reagent-select-actions', 
									['reagent_id' => $reagent_id]);
            })->label('Select')
					->unsortable(),
					
			Column::name('reagent_code')
				->label('Code'),
				 
			Column::name('name')
				->label('Name')
				->sortBy('name'),
			
			Column::name('nick_name')
				->label('NickName')
				->sortBy('name'),
				
			Column::name('users.name')
				->label('Made By')
				->sortBy('madeby_id'),
				
			Column::name('description')
				->label('Description')	
				->truncate(15)
		];
   }
	
	public function selectedReagentId($value)
	{
		$this->reagent_id = $value;
		$eventName = "reagentSelected";
		$params= ["reagent_id"=>$value];
		$this->emit($eventName, $params)->up();
	}
}