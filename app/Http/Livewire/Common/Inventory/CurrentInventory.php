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

class CurrentInventory extends LivewireDatatable
{
	public $value;
	
	public $model = Products::class;

   public function columns()
   {
		return [
			Column::name('categories.name')
			->label('Category ID')
			->filterable($this->categories),
			
			Column::name('pack_mark_code')
			->searchable(),
			
			Column::name('catalog_id')
				->label('Cat #')
				 ->searchable(),
				 
			Column::name('name')
				->label('Name')
				->sortBy('name')
				->searchable(),
				
			Column::name('quantity_left')
				->defaultSort('asc')
				->label('Quantity Left'),
				
			Column::name('units.description')
				->label('Unit'),
			
			Column::name('full_empty')
				->label('Status'),
				
			DateColumn::name('date_entered')
				->label('Creation Date')
				->filterable()
		];
   }
	
	public function getCategoriesProperty()
	{
		return Categories::pluck('name');
	}


}
