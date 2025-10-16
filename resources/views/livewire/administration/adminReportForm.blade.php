	<div class="p-5">
		<table class="w-2/3 p-5 text-gray-700">
			<thead>
				<tr>
				  <th class="text-left text-gray-900"></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Doc.No*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="doc_version" wire:model="doc_version" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_version') <span class="error">{{ $message }}</span> @enderror
						</label>
					 </td>
				
					<td class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Rev*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="doc_version_rev" wire:model="doc_version_rev" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_version_rev') <span class="error">{{ $message }}</span> @enderror
						</label> 
					</td>
				
					<td class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Date*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="doc_version_date" wire:model="doc_version_date" type="date">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_version_date') <span class="error">{{ $message }}</span> @enderror
						</label>
					</td>
				</tr>
				
				<tr>
					<td class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Superceds
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="doc_supercedes" wire:model="doc_supercedes" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_supercedes') <span class="error">{{ $message }}</span> @enderror
						</label>
					</td>
				
					<td class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Superceds Rev*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="doc_supercedes_rev" wire:model="doc_supercedes_rev" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_supercedes_rev') <span class="error">{{ $message }}</span> @enderror
						</label> 
					</td>
				
					<td class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Supercedes Date*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-auto py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="doc_supercedes_date" wire:model="doc_supercedes_date" type="date">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_supercedes_date') <span class="error">{{ $message }}</span> @enderror
						</label>
					</td>
				</tr>

				<tr>
					<td colspan="3" class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Report ID*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-3/4 py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="report_id" wire:model="report_id" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('report_id') <span class="error">{{ $message }}</span> @enderror
						</label>
					</td>
				</tr>
				<tr>
					<td  colspan="3" class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Report Title*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded 
						w-3/4 py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" 
						id="report_title" wire:model="report_title" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('report_title') <span class="error">{{ $message }}</span> @enderror
						</label> 
					</td>
				</tr>
				<tr>                                   
					<td colspan="3" class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Report Gist*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-3/4 py-1 
						text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" 
						id="report_gist" wire:model="report_gist" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('report_gist') <span class="error">{{ $message }}</span> @enderror
						</label>
					 </td>
				</tr>
				
				<tr>
					<td colspan="3" class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Notes*
						</label>
						<input class="shadow appearance-none border border-red-500 px-5 rounded w-3/4 py-1 
						text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" 
						id="notes" wire:model="notes" type="text">
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('notes') <span class="error">{{ $message }}</span> @enderror
						</label>
					 </td>
				</tr>	
				<tr>
					<td colspan="3" class="text-sm text-gray-900" align="left">
						<label class="block text-gray-900 text-sm font-bold mb-2" for="username">
							Upload Report*
						</label>
						<input type="file" class="px-5 pt-0 mb-0" placeholder="Upload File" wire:model="fileref" multiple>
						</br>
						<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
							@error('doc_version') <span class="error">{{ $message }}</span> @enderror
						</label>
					 </td>
				</tr>	

				
			</tbody>
		</table>
	</div>
	<label class="error text-orange-900 px-5 text-sm font-bold pt-0 mb-0" for="usercode">
		@if( $progress )
			<progress max=100 wire:model="progress" />
		@endif
	</label>
	<label class="error text-orange-900 px-5 text-sm font-bold pt-0 mb-0" for="usercode">
	{{ $errMessage }}
	</label>
	</br>
	<label class="block text-gray-900 text-sm font-normal py-5 mb-2" for="username">
		@hasanyrole('herdmanager')
			@if($addNew)
				<button wire:click="addNewRep()" class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal py-2 px-2  mx-3 rounded">Add New</button>
			@endif
		@endhasanyrole
	</label>
	
	<script>
		window.addEventListener('livewire-upload-progress', event => {
		  @this.set( 'progress', event.detail.progress );
		});
	</script>