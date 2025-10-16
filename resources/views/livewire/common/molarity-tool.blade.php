<div>
    {{-- The Master doesn't talk, he acts. --}}
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
	 	<!--Container-->
	<div class="container w-full mx-auto pt-20">
		<div class="w-full px-4 md:px-0 md:mt-8 mb-16 text-gray-800 leading-normal">
			<!--Console Content-->
			<div class="flex flex-wrap">
				<!--Metric Card  -->
				<!--/Metric Card-->
				<!--Metric Card  -->
				<!--/Metric Card-->
			</div>
			<!--End of Console content-->
			<!--Divider-->
			<hr class="border-b-2 border-gray-600 my-4 mx-4">
			<!--Divider-->
			<div class="flex flex-row flex-wrap flex-grow mt-2">
				<!-- Left Panel Graph Card-->
				<div class="w-full md:w-full p-3">
					<div class="bg-orange-100 border border-gray-800 rounded shadow">
						<div class="border-b border-gray-800 p-3">
							<h5 class="font-bold uppercase text-gray-900">Molarity Calculator</h5>
						</div>
						<div class="errors">
							<div class="alert alert-success">					
							</div>
						</div>
						<div class="p-5">
							<table class='table-auto mx-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
								<thead class="bg-gray-900">
									<tr class="text-white text-left">
										<th colspan="5" class="font-semibold text-sm uppercase px-6 py-2"> Molar Calculator </th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="px-6 py-2 text-sm text-gray-900" align="left">
											<input
												wire:model="formulaWeight"
												class="border rounded mt-1 mx-1  p-2 w-2/3 
												sm:text-sm sm:leading-5"
												placeholder="Formula Weight"
											/>
										</td>
										<td class="px-6 py-2 text-sm text-gray-900">
											<input
												wire:model="desiredVolume"
												class="border rounded mt-1 mx-1  p-2 w-1/2 
												sm:text-sm sm:leading-5"
												placeholder="Final Volume"
											/>
											<select class="shadow appearance-none border 
												rounded w-2/5 py-2 px-3 mt-2 mb-2 
												text-base text-gray-900 leading-tight 
												focus:outline-none focus:shadow-outline" 
												name="sex" id="sex" 
												wire:model="desiredVolUnit">
												<option value="0">Select</option>
												<option value="1">Liters L</option>
												<option value="2">Milli L</option>
												<option value="3">Micro L</option>
											</select>
										</td>
										<td class="px-6 py-2text-sm text-gray-900" align="left">	
											<input
												wire:model="desiredConc"
												class="border rounded mt-1 mx-1  p-2 w-1/2 
												sm:text-sm sm:leading-5"
												placeholder="Desired Concentration"
											/>
											<select class="shadow appearance-none border 
												rounded w-2/5 py-2 px-3 mt-2 mb-2 
												text-base text-gray-900 leading-tight 
												focus:outline-none focus:shadow-outline" 
												name="sex" id="sex" wire:model="desiredConcUnit">
												<option value="0">Select</option>
												<option value="1">Molar</option>
												<option value="2">Milli M</option>
												<option value="3">Micro M</option>
												<option value="4">Nano M</option>
												<option value="5">Pico M</option>
												<option value="6">Femto M</option>
											</select>												
										</td>
									</tr>
									<tr>
										<td class="px-6 py-2 text-sm text-gray-900" align="left">
											@error('formulaWeight') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
										</td>
										<td class="px-6 py-2 text-sm text-gray-900">
											@error('desiredVolume') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
											</br>
											@error('desiredVolUnit') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror

										</td>
										<td class="px-6 py-2text-sm text-gray-900" align="left">	
											@error('desiredConc') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
											</br>
											@error('desiredConcUnit') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
										
										</td>
										<td class="px-6 py-2 text-sm text-gray-900" align="left">	
											
										</td>
										<td class="text-sm text-gray-900">		
										</td>
									</tr>
									<tr>
										<td colspan="5" class="px-6 py-2 font-bold text-lg text-gray-900" align="center">
											@if( $resultMassG != "")
												Result:
												</br>
												{{ $resultMassG }}  g 
												</br>
												{{ $resultMassG*1000 }}  mg 
											@endif
										</td>
									</tr>
									<tr>
										<td colspan="5" class="px-6 py-2 font-bold text-lg text-gray-900" align="center">
											<button wire:click="calculateMass()" 
												class="bg-blue-800 w-22 hover:bg-blue-800 
												text-white font-normal py-2 px-4 mx-3  rounded">
												Calculate
											</button>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
						</br>    
					</div>
				</div>
			</div>
			
			<div class="flex flex-row flex-wrap flex-grow mt-2">
				<!-- Left Panel Graph Card-->
				<div class="w-full md:w-full p-3">
					<div class="bg-orange-100 border border-gray-800 rounded shadow">
						<div class="border-b border-gray-800 p-3">
							<h5 class="font-bold uppercase text-gray-900">Solution Dilution Calculator</h5>
						</div>
						<div class="errors">
							<div class="alert alert-success">
							
							</div>
						</div>
						<div class="p-5">
							<table class='table-auto mx-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
								<thead class="bg-gray-900">
									<tr class="text-white text-left">
										<th colspan="5" class="font-semibold text-sm uppercase px-6 py-2"> Dilution Calculator </th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td class="px-6 py-2 text-sm text-gray-900" align="left">
											<input
												wire:model="m1"
												class="border rounded mt-1 mx-1  p-2 w-1/3 
												sm:text-sm sm:leading-5"
												placeholder="Stock Molarity"
											/>
											<select class="shadow appearance-none border 
												rounded w-1/3 py-2 px-3 mt-2 mb-2 
												text-base text-gray-900 leading-tight 
												focus:outline-none focus:shadow-outline" 
												name="sex" id="sex" wire:model="smu1">
												<option value="0">Select</option>
												<option value="1">Molar</option>
												<option value="2">Milli M</option>
												<option value="3">Micro M</option>
												<option value="4">Nano M</option>
												<option value="5">Pico M</option>
												<option value="6">Femto M</option>
											</select>
										</td>
										<td class="px-6 py-2text-sm text-gray-900" align="left">	
											<input
												wire:model="m2"
												class="border rounded mt-1 mx-1  p-2 w-1/3 
												sm:text-sm sm:leading-5"
												placeholder="Desired Molarity"
											/>
											<select class="shadow appearance-none border 
												rounded w-1/3 py-2 px-3 mt-2 mb-2 
												text-base text-gray-900 leading-tight 
												focus:outline-none focus:shadow-outline" 
												name="sex" id="sex" wire:model="dmu2">
												<option value="0">Select</option>
												<option value="1">Molar</option>
												<option value="2">Milli M</option>
												<option value="3">Micro M</option>
												<option value="4">Nano M</option>
												<option value="5">Pico M</option>
												<option value="6">Femto M</option>
											</select>											
										</td>
										<td class="px-6 py-2 text-sm text-gray-900">
											<input
												wire:model="v2"
												class="border rounded mt-1 mx-1  p-2 w-1/3 
												sm:text-sm sm:leading-5"
												placeholder="Desired Volume"
											/>
											<select class="shadow appearance-none border 
												rounded w-1/3 py-2 px-3 mt-2 mb-2 
												text-base text-gray-900 leading-tight 
												focus:outline-none focus:shadow-outline" 
												name="sex" id="sex" 
												wire:model="dvu2">
												<option value="0">Select</option>
												<option value="1">Liters L</option>
												<option value="2">Milli L</option>
												<option value="3">Micro L</option>
											</select>											
										</td>
									</tr>
									<tr>
										<td class="px-6 py-2 text-sm text-gray-900" align="left">
											@error('m1') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
											</br>
											@error('smu1') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
										</td>
										<td class="px-6 py-2 text-sm text-gray-900">
											@error('m2') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
											</br>
											@error('dmu2') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
										</td>
										<td class="px-6 py-2text-sm text-gray-900" align="left">	
											@error('v2') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
											</br>
											@error('dvu2') <span class="error text-sm text-red-900">{{ $message }}</span> @enderror
										</td>
									</tr>
									<tr>
										<td colspan="5" class="px-6 py-2 font-bold text-lg text-red-600" align="center">
											@if( $resultv != "")
												Result:
												</br>
												{{ $resultv }}   
											@endif
										</td>
									</tr>
									<tr>
										<td colspan="3" class="px-6 py-2 font-bold text-lg text-gray-900" align="center">
											<button wire:click="calculateDilution" 
												class="bg-blue-800 w-22 hover:bg-blue-800 
												text-white font-normal py-2 px-4 mx-3  rounded">
												Calculate
											</button>
										</td>
									</tr>
									
								</tbody>
							</table>
						</div>
						</br>    
					</div>
				</div>
			</div>
			<!--Divider-->				
			<!--/table Card-->
		</div>
		<!--/ Console Content-->
	</div>
	<!--/container-->
</div>
