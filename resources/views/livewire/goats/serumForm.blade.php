	<!--Table Card-->
	<div class="w-full md:w-1/2 p-3">
      <div class="bg-orange-100 border border-gray-800 rounded shadow">
			<div class="border-b border-gray-800 p-3">
				 <h5 class="font-bold uppercase text-gray-900">Details of Herd Id: {{ $herd_id }}</h5>
			</div>
			<div class="p-5">
				<!-- insert table -->
				<table class="w-full p-5 text-gray-700">
					<thead>
						<tr>
							 <th class="content-left">
								  Select
							 </th>
						</tr>
					</thead>
					<tbody>        
						<tr>
							<td colspan="3">
								<label class="block text-gray-900 text-sm font-bold pt-3 mb-2" for="seram">
									Plasma										  
									<input type="radio" wire:model="serumTiterRadio" value="serum"  
										class="w-5 h-5 mx-2 text-blue-600 bg-gray-100 border-gray-500 
										focus:ring-blue-500 dark:focus:ring-blue-600 
										dark:ring-offset-gray-800 focus:ring-2 
										dark:bg-gray-700 dark:border-gray-600">
								</label>
							</td>
							<td colspan="3">
								<label class="block text-gray-900 text-sm font-bold pt-3 mb-2" for="titerx">
								  Titer										  
								  <input type="radio" wire:model="serumTiterRadio" value="titer"
										class="w-5 h-5 mx-2 text-blue-600 bg-gray-100 border-gray-500 
										focus:ring-blue-500 dark:focus:ring-blue-600 
										dark:ring-offset-gray-800 focus:ring-2 
										dark:bg-gray-700 dark:border-gray-600">
								</label>
							</td>
						</tr>
						
					</tbody>    
				</table> 
				<!-- end of table -->
				<hr class="border-b-2 border-gray-600 my-2 mx-1">
				<!-- serum panel -->
				@if($viewSerumPanel)    
					@include('livewire.goats.serumFormNew')
				@endif  
				<!-- end of serum panel -->
    
				<!-- titer panel -->
				@if($viewTiterPanel)
					@include('livewire.goats.titerForm')
				@endif
         </div>
		</div>
	</div>
	<!--/table Card-->