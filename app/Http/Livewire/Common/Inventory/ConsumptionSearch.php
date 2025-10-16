<?php

namespace App\Http\Livewire\Common\Inventory;

use Livewire\Component;

use App\Models\Consumption;
use App\Models\Products;
//use App\Models\Categories;

use App\Models\User;

use Illuminate\Support\Str;
use Mediconesystems\LivewireDatatables\Column;
use Mediconesystems\LivewireDatatables\NumberColumn;
use Mediconesystems\LivewireDatatables\DateColumn;
use Mediconesystems\LivewireDatatables\Http\Livewire\LivewireDatatable;

class ConsumptionSearch extends LivewireDatatable
{
	public $hideable = 'select';
	
	public $exportable = true;
	
	public $model = Consumption::class;
	


    /**
     * Write code on Method
     *
     * @return response()
     */
   public function columns()
   {
		return [
			//Column::callback(['pack_mark_code'], function ($exptsample_id) {
         //       return view('livewire.common.inventory.exptsample-selectactions', 
			//						['exptsample_id' => $exptsample_id]);
         //   })->unsortable(),

			Column::name('pack_mark_code')
				->label('PMC'),
			
			Column::name('product.resproject_id')
				->label('Project'),
				
			//Column::name('description')
			//	->label('Desc')
			//	->truncate(20)
			//	->sortBy('description'),
				
			Column::name('user.name')
				//->filterable($this->user->pluck('name'))
				->label('Used By'),
				
			Column::name('product.name')
				->label('Name')
				->hideable(),
				
			Column::name('quantity_consumed')
				->label('Consumed')
				->hideable(),	
				
			Column::name('units.description')
				->label('Unit')
				->hideable(),

			Column::name('experiment_id')
				->label('Expt/ Purpose')
				->hideable(),
	
			Column::name('experiment_date')
				->label('Date Used')
				->hideable(),
			
			Column::name('notes')
				->label('Notes')
				->truncate(15)
				->hideable(),
				
			DateColumn::name('created_at')
				->label('Created Date')
				->hideable(),
		];
   }
	 
	public function getUserProperty()
	{
		return User::all();
	}
}
