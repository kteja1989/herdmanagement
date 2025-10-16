<?php

namespace App\Http\Livewire\Common\Inventory;

use Livewire\Component;

use App\Models\Products;
use App\Models\Categories;

use Illuminate\Support\Str;
use Mediconesystems\LivewireDatatables\Column;
use Mediconesystems\LivewireDatatables\NumberColumn;
use Mediconesystems\LivewireDatatables\DateColumn;
use Mediconesystems\LivewireDatatables\Http\Livewire\LivewireDatatable;

class InventorySearch extends LivewireDatatable
{
	public $model = Products::class;
	
	public $value;
	//public $categories = Categories::class;
	
    /**
     * Write code on Method
     *
     * @return response()
     */
   public function columns()
   {
		return [
		
			//Column::name('category_id')
			//->label('Category ID')
			//->filterable($this->categories->name),
			
			Column::callback(['pack_mark_code'], function ($pack_mark_code) {
            return view('livewire.common.inventory.select-actions', 
								['pack_mark_code' => $pack_mark_code]);
            })->label('Select')
					->unsortable(),
					
			Column::name('catalog_id')
				->label('Cat #'),
				 
			Column::name('name')
				->label('Name')
				->sortBy('name'),
				
			Column::name('pack_mark_code'),

			DateColumn::name('date_entered')
				->label('Creation Date')	
		];
   }
	
	public function selectedCatalogId($value)
	{
		$this->pack_mark_code = $value;
		$eventName = "itemSelected";
		$params= ["pack_mark_code"=>$value];
		$this->emit($eventName, $params)->up();
	}		
}
