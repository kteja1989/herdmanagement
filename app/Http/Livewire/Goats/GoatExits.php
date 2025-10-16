<?php

namespace App\Http\Livewire\Goats;

use Livewire\Component;

use App\Models\Exitedgoats;

use Illuminate\Support\Str;
use Mediconesystems\LivewireDatatables\Column;
use Mediconesystems\LivewireDatatables\NumberColumn;
use Mediconesystems\LivewireDatatables\DateColumn;
use Mediconesystems\LivewireDatatables\Http\Livewire\LivewireDatatable;

class GoatExits extends LivewireDatatable
{
 	public $value;
	
	public $model = Exitedgoats::class;

   public function columns()
   {
		return [
		
			Column::name('goat_id')
				->label('Goat ID')
				->searchable(),
				
			Column::name('herd_id')
				->label('ID')
				->searchable(),

			Column::name('dob')
				->label('DoB')
				->searchable(),
			
			Column::name('gender')
				->label('Gender')
				->searchable(),
				
			Column::name('age')
				->label('Age')
				->searchable(),	

			Column::name('age_unit')
				->label('Unit')
				->searchable(),
				
			Column::name('exit_age')
				->label('Exit Age')
				->searchable(),
				
			Column::name('source')
				->label('Source')
				->sortBy('name')
				->searchable(),	

			Column::name('genetic_background')
				->label('Gen Back')
				->sortBy('name')
				->searchable(),

			Column::name('source_reference')
				->label('Source Ref')
				->sortBy('name')
				->searchable(),
				
			Column::name('source_ref_file')
				->label('Source File')
				->sortBy('name')
				->searchable(),
				
			Column::name('quarantine_start')
				->label('Qurant Start')
				->sortBy('name')
				->searchable(),
				
			Column::name('quarantine_end')
				->label('Qurant End')
				->sortBy('name')
				->searchable(),

			Column::name('inducted_date')
				->label('Date Induct')
				->sortBy('name')
				->searchable(),

			Column::name('quarantine_end')
				->label('Qurant End')
				->sortBy('name')
				->searchable(),

			Column::name('sound_cert')
				->label('Sound Cert')
				->sortBy('name')
				->searchable(),	

			Column::name('sound_cert_date')
				->label('Sound Cert')
				->sortBy('name')
				->searchable(),			

			Column::name('postmortem_certfile')
				->label('PM File')
				->sortBy('name')
				->searchable(),	

			Column::name('postmortem_certdate')
				->label('PM Date')
				->sortBy('name')
				->searchable(),

			Column::name('carcass_disp_file')
				->label('Carcass File')
				->sortBy('name')
				->searchable(),

			Column::name('carcass_disp_date')
				->label('Carcass Date')
				->sortBy('name')
				->searchable(),
				
		];
   }

}
