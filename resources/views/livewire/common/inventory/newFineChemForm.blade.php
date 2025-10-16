	<!--Table Card-->                
	<!-- insert table -->
	<table class="w-full p-5 text-gray-700">
		<thead>
			<tr>
				<th colspan="4" align="center">
				@hasanyrole('herdmanager')
				<button wire:click="showNewCategoryCreation()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Add Category</button>
				@endhasanyrole
				</th>
			</tr>
		</thead>
		<tbody> 
			<tr>
				<td colspan="4">
					<label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="category">Category*</label>
					<div class="relative h-8 w-72 min-w-[200px]">
						<select wire:model="category_id" class="form-select appearance-none
							block	w-full px-3 py-1.5 text-base
							font-normal text-gray-700	bg-white bg-clip-padding
							bg-no-repeat border border-solid border-gray-300
							rounded transition ease-in-out m-0
							focus:text-gray-700 focus:bg-white border 
							border-red-500 rounded focus:border-blue-600 
							focus:outline-none" 	 
							aria-label="Category">
						<option value="-1">Select</option>
							@foreach($categories as $category)
							<option value="{{ $category->category_id }}">{{ $category->name }}</option>
							@endforeach
						</select>
					</div>
				</td>
			</tr>
			<tr>
				<td colspan="4">
					<label class="block text-gray-900 text-sm font-bold font-normal mt-3 mb-2" for="bulkcode">Select Project*</label>
					<div class="relative h-8 w-72 min-w-[200px]">
						<select wire:model="resproj_id" class="form-select appearance-none
							block	w-full px-3 py-1.5 text-base
							font-normal text-gray-700	bg-white bg-clip-padding
							bg-no-repeat border border-solid border-gray-300
							rounded transition ease-in-out m-0
							focus:text-gray-700 focus:bg-white border 
							border-red-500 rounded focus:border-blue-600 
							focus:outline-none" 	 
							aria-label="Category">
							
						<option value="-1">Select</option>
							@foreach($allActiveResProjects as $aarp)
							<option value="{{ $aarp->resproject_id }}">{{ $aarp->title }}</option>
							@endforeach
						</select>
					</div>
				</td>
			</tr>
			
			<tr>
				<td colspan="4"> 
					<label class="block text-gray-900 text-sm font-bold pt-3 mb-2" for="stroeinfos">
						Product Information*
					</label>
				</td>
			</tr>
			<tr>
				<td>
				  <label class="block text-gray-900 text-sm font-normal font-bold mb-2" for="type">Cat Number*</label>
				  <input class="shadow appearance-none border border-red-500 rounded w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="description" wire:model="catalog_number" type="text">
				</td>
				<td colspan="3">
				  <label class="block text-gray-900 text-sm font-bold mb-2" for="sampdesc">Name*</label>
				  <input placeholder="Description" class="shadow appearance-none border border-red-500 rounded w-full py-1 px-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" wire:model.defer="item_desc">
				</td>
			</tr>
			


			<tr>
				<td>
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="bulkcode">Vendor</label>
					<div class="relative h-8 w-72 min-w-[200px]">
						<select wire:model="source_desc" class="form-select appearance-none
							block	w-full px-3 py-1.5 text-base
							font-normal text-gray-700	bg-white bg-clip-padding
							bg-no-repeat border border-solid border-gray-300
							rounded transition ease-in-out m-0
							focus:text-gray-700 focus:bg-white border 
							border-red-500 rounded focus:border-blue-600 
							focus:outline-none" 	 
							aria-label="Category">
						<option value="-1">Select</option>
							@foreach($suppliers as $supplier)
							<option value="{{ $supplier->supplier_id }}">{{ ucfirst($supplier->name) }}</option>
							@endforeach
						</select>
					</div>
				</td>
				<td>
				  <label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="usercode">Pack Size</label>
				  <input class="shadow appearance-none border border-red-500 rounded w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="approvedBy" wire:model="pack_size" type="text">
				</td>
				<td>
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="bulkcode">Unit Desc</label>
					<div class="relative h-8 w-72 min-w-[200px]">
						<select wire:model="unit_desc" class="form-select appearance-none
							block	w-full px-3 py-1.5 text-base
							font-normal text-gray-700	bg-white bg-clip-padding
							bg-no-repeat border border-solid border-gray-300
							rounded transition ease-in-out m-0
							focus:text-gray-700 focus:bg-white border 
							border-red-500 rounded focus:border-blue-600 
							focus:outline-none" 	 
							aria-label="Category">
							
							<option value="-1">Select</option>
								@foreach($units as $unit)
								<option value="{{ $unit->unit_id }}">{{ ucfirst($unit->description) }}</option>
								@endforeach
						</select>
					</div>
				</td>
				<td>
				  <label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="bulkcode">Num Packs</label>
				  <input class="shadow appearance-none border border-red-500 rounded 
				  w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none 
				  focus:shadow-outline" id="approvedDate" wire:model="number_packs" type="text">
				</td>
			</tr>

			<tr>
				<td>
				  <label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="usercode">
				  Batch Code
				  </label>
				  <input class="shadow appearance-none border border-red-500 rounded 
				  w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" 
				  wire:model="batchCode" 
				  type="text">
				</td>
			</tr>

			<tr>
				<td colspan="2">
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="bulkcode">
					Date MFD
					</label>
						<input class="shadow appearance-none border border-red-500 rounded 
							w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none 
							focus:shadow-outline" id="approvedDate" wire:model="dateMFD" type="date">
				</td>
				
				<td colspan="2">
				  <label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="bulkcode">
				  Expiry date
				  </label>
				  <input class="shadow appearance-none border border-red-500 rounded 
				  w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none 
				  focus:shadow-outline" id="approvedDate" wire:model="dateExpiry" type="date">
				</td>
			</tr>
			
			<tr>
				<td colspan="4"> 
					<label class="block text-gray-900 text-sm font-bold pt-3 mb-2" for="stroeinfos">
						Storage Information*
					</label>
				</td>
			</tr>
			
			<tr>
				<td>
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="username">Container*</label>
					<div class="relative h-8 w-72 min-w-[200px]">
						<select wire:model="container_id" class="form-select appearance-none
							block	w-full px-3 py-1.5 text-base
							font-normal text-gray-700	bg-white bg-clip-padding
							bg-no-repeat border border-solid border-gray-300
							rounded transition ease-in-out m-0
							focus:text-gray-700 focus:bg-white border 
							border-red-500 rounded focus:border-blue-600 
							focus:outline-none" 	 
							aria-label="Category">
							
						<option value="-1">Select</option>
							@foreach($repositories as $row)
							<option value="{{ $row->repository_id }}">{{ $row->repository_type }}</option>
							@endforeach
						</select>
					</div>
				</td>
				<td>
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="username">Compartment ID*</label>
					<input size="15" class="shadow appearance-none border border-red-500 rounded w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="validTill" wire:model="rack_shelf" type="text">
				</td>
				<td>
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="username">Box/Sack ID*</label>
					<input size="15" class="shadow appearance-none border border-red-500 rounded w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="validTill" wire:model="box_sack" type="text">
				</td>
				<td>
					<label class="block text-gray-900 text-sm font-bold font-normal mb-2" for="seriescode">Location ID</label>
					<input size="15" class="shadow appearance-none border border-red-500 rounded w-full py-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" id="approvedRef" wire:model="location_code" type="text">
				</td>
			</tr>
			
			<tr>
				<td colspan="4">
					<label class="block text-gray-900 text-sm pt-3 mb-2" for="sampdesc">
						Notes, If any
					</label>
					<input type="text" placeholder="Sample remarks, if any" class="h-15 shadow appearance-none border border-red-500 rounded w-full py-1 px-1 text-gray-700 mb-1 leading-tight focus:outline-none focus:shadow-outline" wire:model.defer="note_remark">
				</td>
			</tr>
			<tr>
				 <td colspan="3" class="text-sm text-gray-900">
					</br>
					@hasanyrole('herdmanager')
					<button wire:click="postProductInfo()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Add To Inventory</button>
					@endhasanyrole
				 </td>
			</tr>
		</tbody>    
	</table>	