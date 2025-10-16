	<!-- List of samples found as table -->
	@if($viewGoatList)
		<table class="w-full p-5 text-gray-700">
			<thead>
				<tr>
					<!-- th align="left">Select</th -->
					<th align="left">ID</th>
					<th align="left">Titer Value</th>
				</tr>
			</thead>
			<tbody> 
				@foreach($curGoatList as $row)
					<tr>
						<td> 
							 {{ $row->goat_id }}
						</td>
						<td>
							 <input wire:key="valter_{{ $row->goat_id }}" wire:model="titervalue.{{ $row->goat_id }}" type="text"
							 class="shadow appearance-none border border-red-500 rounded 
							 w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none 
							 focus:shadow-outline" placeholder="Titer Value">
						</td>
					</tr>
				@endforeach
			</tbody>    
		</table>
		<!--  -->
		<hr class="border-b-2 border-gray-600 my-2 mx-1">
		<!--  -->
		<table class="w-full p-5 text-gray-700">
			<thead>
				<tr>
					<th align="left">
						 
						 
					</th>
				</tr>
			</thead>
			 <tbody> 
				  <tr>
						<td class="py-3" colspan="2"> 
							<label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="soptiter">Titer SOP</label>
							<select class="form-select appearance-none
								block	w-full px-3 py-1.5 text-base
								font-normal text-gray-700	bg-white bg-clip-padding
								bg-no-repeat border border-solid border-gray-300
								rounded transition ease-in-out m-0
								focus:text-gray-700 focus:bg-white border border-red-500 rounded 
								focus:border-blue-600 focus:outline-none" id="idsoptiter" 
								wire:model="titersop_id" aria-label="Default select example">
								<option selected>Select Titer SOP</option>
									@foreach($sopids as $sop)
										<option value="{{ $sop->sop_id }}">{{ $sop->title }}</option>
									@endforeach
							</select>
							<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="erridsoptiter">
							  @error('titersop_id') <span class="error">{{ $message }}</span> @enderror
							</label>
						</td>
				  </tr>
				  
				  <tr>
						<td class="py-3" colspan="2"> 
							<label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="idserum">Serum ID</label>
							<select class="form-select appearance-none
								block	w-full px-3 py-1.5 text-base
								font-normal text-gray-700	bg-white bg-clip-padding
								bg-no-repeat border border-solid border-gray-300
								rounded transition ease-in-out m-0
								focus:text-gray-700 focus:bg-white border border-red-500 rounded focus:border-blue-600 focus:outline-none" id="idsertiterx" wire:model="titerserum_id" aria-label="Default select example">
								<option selected>Select Serum ID</option>
								@foreach($sopids as $sop)
									<option value="{{ $sop->sop_id }}">{{ $sop->title }}</option>
								@endforeach
							</select>
							<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="erridsertiterx">
							  @error('titerserum_id') <span class="error">{{ $message }}</span> @enderror
							</label>
						</td>
				  </tr>
				  
				  <tr>
						<td class="py-3">
							 <label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="reftiter">Titer Reference (Department)</label>
							 <input size="15" class="w-full shadow appearance-none border border-red-500 rounded py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="reftiter" wire:model="titer_ref" type="text">
							 <label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="errtiteref">
								  @error('titer_ref') <span class="error">{{ $message }}</span> @enderror
							 </label>
						</td>
				  
						<td class="py-3">
							 <label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="perfby">Performed By</label>
							 <input size="15" class="w-full shadow appearance-none border border-red-500 rounded py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="donetiterby" wire:model="titerdone_by" type="text">
							 <label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="errperfby">
								  @error('titerdone_by') <span class="error">{{ $message }}</span> @enderror
							 </label>
						</td>
				  </tr>
				  
				  <tr>
						<td class="py-3">
							 <label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="species">Date Performed</label>
							 <input size="15" class="w-full shadow appearance-none border border-red-500 rounded py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="datetiter" wire:model="titer_date" type="date">
							 <label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
								  @error('titer_date') <span class="error">{{ $message }}</span> @enderror
							 </label>
						</td>
				  
						<td class="py-3">
							 <label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="type">Authorized By</label>
							 <input size="15" class="w-full shadow appearance-none border border-red-500 rounded py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="authtiterby" wire:model="titerauth_by" type="text">
							 <label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
								  @error('titerauth_by') <span class="error">{{ $message }}</span> @enderror
							 </label>
						</td>
				  </tr>
				  
				  <tr>
						<td class="py-3" colspan="2"> 
							 <label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="nsc">Titer Notes</label>
							 <input  class="shadow appearance-none border border-red-500 rounded w-full py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" name="titernotes" id="titernotes" wire:model="titer_notes" type="text">
							 <label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
								  @error('titer_notes') <span class="error">{{ $message }}</span> @enderror
							 </label>
						</td>
				  </tr>
				  
				  <tr>
						<td colspan="2">
							 <hr class="border-b-2 border-gray-600 my-2 mx-1">
						</td>
				  </tr>
				  
				  <tr>
						<td class="py-3" colspan="2">
							 <label class="block text-orange-900 text-sm font-bold font-normal mb-2" for="nsc">
							 {{ $titerErrorMessage }}
							 </label> 
						</td>
				  </tr>
				  <tr>
						<td class="py-3" colspan="2"> 
							 <button wire:click="titerDataUpdate({{ $herd_id }})" class="bg-pink-800 w-22 hover:bg-blue-800 text-white font-normal py-1 px-2   rounded">Save Data</button>
						</td>
				  </tr>
			 </tbody>    
		</table>
	@else 
		<table class="w-full p-5 text-gray-700">
			 <thead>
				  <tr>
						<th align="left">Goat(s) Not Found</th>
				  </tr>
			 </thead>
			 <tbody> 
			 </tbody>    
		</table>
	@endif
<!--  -->