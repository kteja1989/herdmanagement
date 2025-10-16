<?php

namespace App\Http\Livewire\Common;

use Livewire\Component;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

use App\Models\Tool;
use App\Models\User;

use Validator;

class MolarityTool extends Component
{
   //molarity Calculator variables
   public $formulaWeight, $desiredVolume, $desiredVolUnit, $desiredConc, $desiredConcUnit; 
	public $resultMassG = "";
	
	public $m1, $smu1, $m2, $dmu2, $v2, $dvu2; 
	public $resultv = "";

    public function render()
    {
        return view('livewire.common.molarity-tool');
    }

	public function calculateMass()
	{
		
		$validatedData = $this->validate(
		[
        'formulaWeight'    => 'required|numeric',
		  
        'desiredVolume'    => 'required|numeric',
		  'desiredVolUnit'   => 'numeric|min:1|max:3',
		  
		  'desiredConc'      => 'required|numeric',
		  'desiredConcUnit'  => 'numeric|min:1|max:6',
		],
		
		[
        'formulaWeight.required' => 'The Formula Weight cannot be empty.',
        'formulaWeight.formulaWeight' => 'The Formula Weight must be a number.',
		  
		  'desiredVolume.required' => 'The Desired Volume cannot be empty.',
        'desiredVolume.desiredVolume' => 'The Desired Volume must be a number.',
		  
		  'desiredVolUnit.numeric' => 'The Desired Volume Unit must selected',
		  
		  'desiredConc.required' => 'The Desired Conc cannot be empty.',
        'desiredConc.desiredConc' => 'The Desired Conc must be a number.',
		  
		  'desiredConcUnit.numeric' => 'The Desired Conc Unit must selected',
		],
		[
        'formulaWeight' => 'Formula Weight',
		  'desiredVolume' => 'Desired Volume',
		  'desiredVolUnit' => 'Desired Volume Unit',
		  'desiredConc' => 'Desired Concentration',
		  'desiredConcUnit' => 'Desired Conc Unit',
		]);
		
		//Mass (g) = Concentration (mol/L) * Volume (L) * Formula Weight (g/mol)
		
		$volUnit = ['1' => pow(1, 1), '2' => pow(10, -3), '3' => pow(10, -6)];
		$concUnit = [	'1' => pow(1, 1), 
							'2' => pow(10, -3), 
							'3' => pow(10, -6),
							'4' => pow(10, -9),
							'5' => pow(10, -12),
							'6' => pow(10, -15)];
							
		$x = intval($this->desiredVolUnit);
		$y = intval($this->desiredConcUnit);
		
		$dVol = $this->desiredVolume * $volUnit[$x];
		$dConc = $this->desiredConc * $concUnit[$y];
		
		$massg = $this->formulaWeight * $dVol * $dConc;
		
		$this->resultMassG =  $this->formulaWeight * $dVol * $dConc;
	}
	
	public function calculateDilution()
	{
		$validatedData = $this->validate(
		[
        'm1'    => 'required|numeric',
		  'm2'    => 'required|numeric',
		  'v2'    => 'required|numeric',
		  'smu1'   => 'numeric|min:1|max:6',
		  'dmu2'   => 'numeric|min:1|max:6',
		  'dvu2'   => 'numeric|min:1|max:3',
		],
		[
        'm1.required' => 'The Stock Molarity cannot be empty.',
        'm1.m1' => 'The Stock Molarity must be a number.',
		  		  
		  'm2.required' => 'The Desired Molarity cannot be empty.',
        'm2.m2' => 'The Desired Molarity must be a number.',
		  
		  'v2.required' => 'The Desired Volume cannot be empty.',
        'v2.v2' => 'The Desired Volume must be a number.',
		  
		  'smu1.numeric' => 'The Stock Molarity Unit must selected',
		  'dmu2.numeric' => 'The Desired Molarity Unit must selected',
		  'dvu2.numeric' => 'The Desired Volume Unit must selected',
		  
		],
		[
        'm1' => 'Stock Molarity',
		  'm2' => 'Desired Molarity',
		  'v2' => 'Desired Volume',
		  'smu1' => 'Stock Molarity Unit',
		  'dmu2' => 'Desired Molarity Unit',
		  'dvu2' => 'Desired Volume Unit',
		]);
		
		//Mass (g) = Concentration (mol/L) * Volume (L) * Formula Weight (g/mol)
		
		$volUnit = 	[
							'1' => pow(1, 1), 
							'2' => pow(10, -3), 
							'3' => pow(10, -6),
							'4' => pow(10, -9),
							'5' => pow(10, -12),
							'6' => pow(10, -15)
						];
		
		$volUnitWords = ['1' => "liters", '2' => "milli liters", '3' => "micro liters"];
		
		$concUnit = [	'1' => pow(1, 1), 
							'2' => pow(10, -3), 
							'3' => pow(10, -6),
							'4' => pow(10, -9),
							'5' => pow(10, -12),
							'6' => pow(10, -15)];
							
		$smu1 = intval($this->smu1);
		$dmu2 = intval($this->dmu2);
		$dvu2 = intval($this->dvu2);
		
		$sMol = $this->m1 * $concUnit[$smu1];	
		
		$dMol = $this->m2 * $concUnit[$dmu2];
		
		$dVol = $this->v2 * $volUnit[$dvu2];
		
		$result = (($dMol * $dVol) / ($sMol) ) / $concUnit[$dmu2];

		if( $result > $this->v2 )
		{
			$step = "concentrate";
		}
		else {
			$step = "dilute";
		}
		$this->resultv = "Take ".$result." ".$volUnitWords[$dmu2]." and ".$step." to ".$this->v2." ".$volUnitWords[$dvu2];

	}
}
