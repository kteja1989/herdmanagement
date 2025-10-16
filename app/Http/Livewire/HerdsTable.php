<?php

namespace App\Http\Livewire;

use Livewire\Component;

use App\Models\Herd;

use Illuminate\Support\Str;
use Mediconesystems\LivewireDatatables\Column;
use Mediconesystems\LivewireDatatables\NumberColumn;
use Mediconesystems\LivewireDatatables\DateColumn;
use Mediconesystems\LivewireDatatables\Http\Livewire\LivewireDatatable;


class HerdsTable extends LivewireDatatable
{
	public $value;
	
	public $model = Herd::class;
	
   public function columns()
   {
		return [
			Column::name('herd_id')
				->label('ID')
				->searchable(),
			
			Column::name('Category')
				->label('Cat #')
				->searchable(),
				
			Column::name('Color')
				->label('Color')
				->searchable(),	
				
			Column::name('gender')
				->label('Gender')
				->searchable(),
				
			Column::name('description')
				->label('Use Case')
				->sortBy('name')
				->searchable(),		
				
			NumberColumn::name('total_size')
				->label('Capacity')
				->searchable(),

			NumberColumn::name('total_count')
				->label('Count')
				->searchable(),

			Column::name('incharge_name')
				->label('Incharge')
				->searchable(),
				
			Column::name('health_check')
				->label('Health Check')
				->searchable(),
		];
   }
}
