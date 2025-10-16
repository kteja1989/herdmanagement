	<!-- List of samples found as table -->
	@if($viewGoatList)
		<table class="w-full p-5 text-gray-700">
			<thead>
				<tr>
					<!-- th align="left">Select</th -->
					<th align="left">ID</th>
					<th align="left">Enter Volume</th>
					<th align="left">Last Titer</th>
					<th align="left">Date</th>
				</tr>
			</thead>
			<tbody> 
				@foreach($curGoatList as $row)
					<tr>
						<td> 
							 {{ $row->goat_id }}
						</td>
						<td>
							 <input wire:key="servol_{{ $row->goat_id }}" wire:model="serumvolume.{{ $row->goat_id }}" type="text"
							 class="shadow appearance-none border border-red-500 rounded 
							 w-auto py-1 text-gray-700 mb-1 
							 leading-tight focus:outline-none 
							 focus:shadow-outline" placeholder="Plasma Volume">
						</td>
						<td>
							@if($row->goatTiter != null)
								 {{ $row->goatTiter->titer_value }}
							@else
								ND
							@endif
						</td>
						<td>
							@if($row->goatTiter != null)
								 {{ date('d-m-Y', strtotime($row->goatTiter->created_at)) }}
							@else
								ND
							@endif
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
						<label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="sersopid">Serum SOP Id</label>
						<select class="form-select appearance-none
							block	w-full px-3 py-1.5 text-base
							font-normal text-gray-700	bg-white bg-clip-padding
							bg-no-repeat border border-solid border-gray-300
							rounded transition ease-in-out m-0
							focus:text-gray-700 focus:bg-white border border-red-500 rounded focus:border-blue-600 
							focus:outline-none" id="idserproc" wire:model="serproc_id" aria-label="Default select example">
							<option selected>Select Serum SOP</option>
								@foreach($sopids as $sop)
									<option value="{{ $sop->sop_id }}">{{ $sop->title }}</option>
								@endforeach
						</select>
						 <label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							  @error('serproc_id') <span class="error">{{ $message }}</span> @enderror
						 </label>
					</td>
				</tr>
				<tr>
					<td class="py-3">
						<label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="idbatch">Batch Id</label>
						<input size="15" class="w-full shadow appearance-none border border-red-500 rounded 
							py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" 
							id="idserbatch" wire:model="serbatch_id" type="text">
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
						  @error('serbatch_id') <span class="error">{{ $message }}</span> @enderror
						</label>
					</td>

					<td class="py-3">
						<label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="byauth">Authorized By</label>
						<input readonly size="15" class="cursor-not-allowed w-full shadow appearance-none border border-red-500 rounded py-1.5 text-gray-700 mb-1 
						leading-tight focus:outline-none focus:shadow-outline" id="nameseruser" wire:model="seruser_name" type="text">
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
						  @error('seruser_name') <span class="error">{{ $message }}</span> @enderror
						</label>
					</td>
				</tr>

				<tr>
					<td class="py-3" colspan="2"> 
						<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="noteserum">Serum Notes</label>
						<input  class="shadow appearance-none border border-red-500 rounded w-full py-1.5 text-gray-700 mb-1 leading-tight focus:outline-none 
						focus:shadow-outline" id="noteser" wire:model="sernotes" type="text">
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="errnoteserum">
						  @error('sernotes') <span class="error">{{ $message }}</span> @enderror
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
						<label class="block text-orange-900 text-sm font-bold font-normal mb-2" for="nscerr">
							{{ $serumErrorMessage }}
						</label> 
					</td>
				</tr>
				<tr>
					<td class="py-3" colspan="2"> 
						 <button wire:click="serumDataUpdate({{ $herd_id }})" class="bg-pink-800 w-22 hover:bg-blue-800 text-white font-normal py-1 px-2   rounded">Save Data</button>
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