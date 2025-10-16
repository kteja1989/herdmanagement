	<!--Table Card-->
	<div class="w-full md:w-1/2 p-3">
		<div class="bg-orange-100 border border-gray-800 rounded shadow">
			<div class="border-b border-gray-800 p-3">
				<h5 class="font-bold uppercase text-gray-900">
					Soundness Certificate Details
					@if($goatIDSelected)
						For Goat ID: {{ $goat_id }}
					@endif
				</h5>
			</div>
			<div class="p-5">
				<table class="w-full p-5 text-pink-700">
					<thead>
						<tr>
							<th align="left">Part: A</th>
						</tr>
					</thead>
					<tbody> 
					</tbody>    
				</table>
				<table class="w-full p-5 text-gray-700">
				  <thead>
				  </thead>
				  <tbody>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								A. Bilateral Symmetry
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Head & Neck
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="bilatsym_handn" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600">
									<span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="bilatsym_handn" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600">
									<span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2. Body
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="bilatsym_body" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="bilatsym_body" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3. Height
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="bilatsym_height" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="bilatsym_height" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								B. Eyes
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Symmetry
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_symmetry" value="normal"type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_symmetry" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2. Reflexes 
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_reflexes" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_reflexes" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3. Lids
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_lids" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_lids" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								4. Mucous Membrane
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_mucmemb" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_mucmemb" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>							
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								5.	Cornea
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_cornea" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label> 
								<label class="inline-flex items-center mt-3">
									<input wire:model="eyes_cornea" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								C. Mouth
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Lips
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_lips" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_lips" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Tongue  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_tongue" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_tongue" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Teeth
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_teeth" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_teeth" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								4.	Gums
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_gums" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_gums" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>							
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								5.	Mucous Membrane
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_mucmemb" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_mucmemb" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								6.	Odour
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_odour" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_odour" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								7.	Bite
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_bite" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mouth_bite" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								D. Nasal
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Symmetry
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_symmetry" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_symmetry" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Airflow  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_airflow" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_airflow" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Odour
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_odour" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_odour" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								4.	Mucous Membrane
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_mucmemb" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_mucmemb" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>							
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								5.	Exudate
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_exudate" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="nasal_exudate" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								E. Pharynx, Larynx, Trachea
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Palpation
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_palpat" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_palpat" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Cough Induction  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_coughind" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_coughind" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Auscultation - At rest
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_aucurest" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_aucurest" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								4.	Auscultation- After exercise
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_aucuexer" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="plt_aucuexer" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>			
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								F.	Cardio-vascular
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Palpation (Heart & Pulse)
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="cardvas_palpat" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="cardvas_palpat" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Auscultation - At Rest  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="cardvas_auscrest" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="cardvas_auscrest" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Auscultation - After exercise
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="cardvas_auscexer" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="cardvas_auscexer" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								G.	Pulmonary
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Percussion
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_ion" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_ion" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Auscultation - At Rest  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_auscrest" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_auscrest" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Auscultation - After exercise
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_auscexer" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_auscexer" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								4.	Respiratory Rate-(At rest) 
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_resprate" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="percuss_resprate" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>	
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								H.	Digestive
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Percussion
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="digest_percuss" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="digest_percuss" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Auscultation - At Rest  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="digest_auscrest" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="digest_auscrest" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>								
							</td>
						</tr> 
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Inspection of Dung
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="digest_inspdung" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="digest_inspdung" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								I.	Genital-Urinary 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	External
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="genuri_external" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="genuri_external" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>	
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Inspection & Palpation
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="genuri_inspalp" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="genuri_inspalp" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								J.	Integument  
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1. Integument
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="integu_ment" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="integu_ment" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								K.	Musculo-skeletal   
							</td>
						</tr>												
						<tr>
							<td colspan="6" class="text-lg px-4 text-gray-900" align="left">
								a) Vertebral column
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Symmetry
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_vc_symm" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_vc_symm" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Palpation
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_vc_palp" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_vc_palp" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Manipulation
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_vc_manip" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_vc_manip" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg px-4 text-gray-900" align="left">
								b) Limbs
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Symmetry
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_limb_symm" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_limb_symm" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Palpation
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_limb_palp" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_limb_palp" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Manipulation
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_limb_manip" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_limb_manip" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td
						</tr>
						<tr>
							<td colspan="6" class="text-lg px-4 text-gray-900" align="left">
								c) Gait
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Symmetry
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_symm" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_symm" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Freedom of movement on 
									</br>hard surface
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_fmhs" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_fmhs" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	On soft surface
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_onss" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_onss" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								4.	On straight way
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_onsway" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_onsway" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								5.	Turning both ways
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_tbw" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="mucoskelt_gait_tbw" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>	
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								L. Vices
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Cribbing-weaving- 
								</br> Digging-Savaging-other
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="vices_cwdso" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="vices_cwdso" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Stable manners
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="vices_stabman" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="vices_stabman" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Field manners 
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="vices_fldman" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="vices_fldman" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								M. Nervous System
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Is the Goat nervous  
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="nervsys_norm" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="nervsys_norm" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td colspan="6"class="text-sm text-gray-900 px-8" align="left">
								2.	If so when & where
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-sm text-gray-900 px-8" align="left">
								<textarea wire:model="nervsys_detail"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>							 
							</td>
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								N. Hoof Health
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Whether overgrown   
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="hoofhealt_overgrown" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="hoofhealt_overgrown" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								2.	Normal
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="hoofhealt_normal" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="hoofhealt_normal" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								3.	Wounded
							</td>
							<td class="text-sm text-gray-900" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="hoofhealt_wounded" value="normal" type="radio" class="form-radio h-5 w-5 text-green-600"><span class="ml-2 text-gray-700">Normal</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="hoofhealt_wounded" value="abnormal" type="radio" class="form-radio h-5 w-5 text-red-600"><span class="ml-2 text-gray-700">Abnormal</span>
								</label>							 
							</td>
						</tr>						
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								O. Condition other than normal
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="other_cond"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
					</tbody>	
				</table>	
				
				<hr class="border-b-2 border-gray-600 my-2 mx-1">	
				
				<table class="w-full p-5 text-pink-700">
					<thead>
						<tr>
							<th align="left">Part: B</th>
						</tr>
					</thead>
					<tbody> 
					</tbody>    
				</table>
				
				<table class="w-full p-5 text-gray-700">
				  <thead>
				  </thead>
				  <tbody>						
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								P. Trypanosomiasis (Surra)- Screening Blood Smear
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="trypanosom"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								Q. Babesiosis - (Screening Blood Smear)
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="babesiosis"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								R. Screening for Endo-parasites
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="endo_parasites"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								S. Skin scrapping Test
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="scrapping_test"
									class="peer block min-h-[auto] w-full rounded 
									border-1 border-green-200 bg-transparent px-3 
									py-[0.32rem] leading-[1.6] outline-none 
									transition-all duration-200 ease-linear 
									focus:placeholder:opacity-100 
									data-[te-input-state-active]:placeholder:opacity-100 
									motion-reduce:transition-none dark:text-neutral-200 
									dark:placeholder:text-neutral-200 
									[&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
					</tbody>	
				</table>		

				<hr class="border-b-2 border-gray-600 my-2 mx-1">
				
				<table class="w-full p-5 text-pink-700">
					<thead>
						<tr>
							<th align="left">Part: C</th>
						</tr>
					</thead>
					<tbody> 
					</tbody>    
				</table>

				<table class="w-full p-5 text-gray-700">
				  <thead>
				  </thead>
				  <tbody>
						<tr>
							<td colspan="2" class="text-lg text-gray-900" align="left">
								T.	Vaccinations   
							</td>
						</tr>												
						<tr>
							<td colspan="2" class="text-lg px-4 text-gray-900" align="left">
								1.	Tetanus
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Yes/No
							</td>
							<td class="text-sm text-gray-900 px-8" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="tetanus_vacc" value="yes" type="radio" class="form-radio h-5 w-5 text-green-600">
									<span class="ml-2 text-gray-700">Yes</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="tetanus_vacc" value="no" type="radio" class="form-radio h-5 w-5 text-red-600">
									<span class="ml-2 text-gray-700">No</span>
								</label>							
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								Date
							</td>
							<td class="text-sm text-gray-900 px-8" align="left">
								<input wire:model="tetanus_vacc_date" type="date" class="form-radio h-8 text-blue-600">				 
							</td>
						</tr>
						<tr>
							<td colspan="2" class="text-lg px-4 text-gray-900" align="left">
								2.	Against Rabies
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Yes/No
							</td>
							<td class="text-sm text-gray-900 px-8" align="left">
								<label class="inline-flex items-center mt-3">
									<input wire:model="rabies_vacc" value="yes" type="radio" class="form-radio h-5 w-5 text-green-600">
									<span class="ml-2 text-gray-700">Yes</span>
								</label>
								<label class="inline-flex items-center mt-3">
									<input wire:model="rabies_vacc" value="no" type="radio" class="form-radio h-5 w-5 text-red-600">
									<span class="ml-2 text-gray-700">No</span>
								</label>							 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								Date
							</td>
							<td class="text-sm text-gray-900 px-8" align="left">
								<input wire:model="rabies_vacc_date" type="date" class="form-radio h-8 text-blue-600">
							</td>
						</tr>
						<tr>
							<td colspan="2" class="text-lg px-4 text-gray-900" align="left">
								3.	Others 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								1.	Specify
							</td>
						</tr>
						<tr>
							<td colspan="2" class="text-sm text-gray-900 px-8" align="left">
									<textarea wire:model="other_specify"
									class="peer block min-h-[auto] w-full rounded 
									border-1 border-green-200 bg-transparent px-3 
									py-[0.32rem] leading-[1.6] outline-none 
									transition-all duration-200 ease-linear 
									focus:placeholder:opacity-100 
									data-[te-input-state-active]:placeholder:opacity-100 
									motion-reduce:transition-none dark:text-neutral-200 
									dark:placeholder:text-neutral-200 
									[&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>					 
							</td>
						</tr>
						<tr>
							<td class="text-sm text-gray-900 px-8" align="left">
								Date
							</td>
							<td class="text-sm text-gray-900 px-8" align="left">
								<input wire:model="other_specify_date" type="date" class="form-radio h-8 text-blue-600">			 
							</td>
						</tr>
					</tbody>	
				</table>	

				<hr class="border-b-2 border-gray-600 my-2 mx-1">
				
				<table class="w-full p-5 text-pink-700">
					<thead>
						<tr>
							<th align="left">Part: D</th>
						</tr>
					</thead>
					<tbody> 
					</tbody>    
				</table>

				<table class="w-full p-5 text-gray-700">
				  <thead>
				  </thead>
				  <tbody>						
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								U. Hematology Test
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="hematology_test"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>						

						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								V. Liver Function and Renal Function Tests
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="lft_renft"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
						<tr>
							<td colspan="6" class="text-lg text-gray-900" align="left">
								W. Any Other Information
							</td>
						</tr>		
						<tr>
							<td colspan="6" class="text-sm text-gray-900" align="left">
								<textarea wire:model="other_info"
									class="peer block min-h-[auto] w-full rounded border-1 border-green-200 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
									id="exampleFormControlTextarea1"
									rows="2"
									placeholder="Your message"></textarea>						 
							</td>	
						</tr>
					</tbody>    
				</table>

				<hr class="border-b-2 border-gray-600 my-2 mx-1">
				
				@if($uploadPanelVisible)
				<table class="w-full p-5 text-pink-700">
					<thead>
						<tr>
							<th align="left">Part: E - Uploads Report Files</th>
						</tr>
					</thead>
					<tbody> 
					</tbody>    
				</table>
				
				<table class="min-w-full text-left text-sm font-light">
				  <thead>
				  </thead>
				  <tbody>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-lg text-gray-900" align="left"></td>
						</tr>	
						@if($hideTrypanosomrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									01. PART-B: Trypanosomiasis*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="1" wire:model="trypanosomrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('trypanosomrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideBabesiosisrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									02. PART-B: Babesiosis*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="2" wire:model="babesiosisrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('babesiosisrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideEndoparasitrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									03. PART-B: Endo-parasites*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="3" wire:model="endoparasitrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('endoparasitrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideSkinscraprep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									04. PART-B: Skin Scrapping Test*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="4" wire:model="skinscraprep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('skinscraprep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideTetanusrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									05. PART-C: Tetanus*
								</label>								
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="5" wire:model="tetanusrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('tetanusrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideRabiesrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									06. PART-C: Rabies*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="6" wire:model="rabiesrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('rabiesrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideOtherrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									07. PART-C: Other*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="7" wire:model="otherrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('otherrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideHematologyrep)
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									08. PART-D: Hematology Test*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="8" wire:model="hematologyrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('hematologyrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>
						@endif
						
						@if($hideLftrftrep)
						<tr>
							<td colspan="3" class="mb-4 text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									09. PART-D: LFT and Renal Function*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="9" wire:model="lftrftrep">
								</label>
							 </td>
						</tr>
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('lftrftrep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>	
						@endif
						
						@if($hideOther2rep)						
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									10. PART-D: Any Other Report*
								</label>
							</td>
							<td>
								<label class="block text-gray-900 text-sm" for="username">
								<input type="file" class="pt-0 mb-0" placeholder="Upload File" id="10" wire:model="other2rep">
								</label>
							 </td>
						</tr>	
						<tr class="border-b dark:border-neutral-500">
							<td colspan="6" class="text-sm text-center text-gray-900" align="left">
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('other2rep') <span class="error">{{ $message }}</span> @enderror
								</label>
							</td>
						</tr>			
						@endif
						<tr>
							<td colspan="3" class="text-sm text-gray-900" align="left">
								<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
									
								</label>
								<button wire:click="saveSoundCertFiles()" class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal py-2 px-2  mx-3 rounded">Save</button>		
								</br>
							 </td>
						</tr>
						
						
				  </tbody>
				</table>
				
				@endif
			</div>
		</div>
	</div>
	<!--/table Card-->