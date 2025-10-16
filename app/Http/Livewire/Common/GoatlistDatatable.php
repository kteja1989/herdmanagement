<?php

namespace App\Http\Livewire\Common;

use Livewire\Component;

use App\Models\Goat;
//use App\Models\Categories;

use Illuminate\Support\Str;
use Mediconesystems\LivewireDatatables\Column;
use Mediconesystems\LivewireDatatables\NumberColumn;
use Mediconesystems\LivewireDatatables\DateColumn;
use Mediconesystems\LivewireDatatables\Http\Livewire\LivewireDatatable;

class GoatlistDatatable extends LivewireDatatable
{
	public $value;
	
	public $model = Goat::class;
	
	
   public function columns()
   {
		return [
			Column::name('goat_id')
			->label('Goat ID')
			->searchable(),
			
			Column::name('gender')
			->label('Gender')
			->searchable(),
			
			Column::name('inducted_date')
				->label('Date Inducted')
				 ->searchable(),
			
			Column::name('created_at')
				->label('Date Entered')
				 ->searchable(),
				 
			Column::name('source')
				->label('Source')
				->sortBy('name')
				->searchable(),
				
			Column::callback(['goat_id', 'source'], function ($goat_id, $source) {
                return view('livewire.common.goatlist-actions', ['goat_id' => $goat_id, 'source' => $source]);
            })->unsortable()	
		];
   }
	
	public function selectedGoatId($value)
	{
		$this->goat_id = $value;
		$eventName = "goatSelected";
		$params= ["goat_id" => $value];
		$this->emit($eventName, $params)->up();
	}
}
