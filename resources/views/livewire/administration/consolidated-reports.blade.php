<div>
   {{-- Stop trying to control. --}}
	<div class="container w-full mx-auto pt-20">
		<div class="w-full px-4 md:px-0 md:mt-8 mb-0 text-gray-800 leading-normal">
			{{-- Nothing in the world is as soft and yielding as water. --}}
			{{-- Stop trying to control. --}}
			{{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
			{{-- Do your work, then step back. --}}
			<!--End of Console content-->
			<div class="container w-full mx-auto pb-20">
				<div class="w-full px-4 md:px-0 md:mt-2 mb-3 text-gray-800 leading-normal">
					<!--Divider-->
						<!--Console Content-->
						<div class="flex flex-wrap">
							@include('livewire.administration.flexwrapConsolidatedReports') 
						 </div>
						<!-- End of Console Content-->
					<!--Divider-->
					<div class="flex flex-row flex-wrap flex-grow mt-2">
						<!-- Left Panel Graph Card-->
						<div class="w-full md:w-full p-3">
							<div class="bg-orange-100 border border-gray-800 rounded shadow">
								<div class="border-b border-gray-800 p-3">
									 <h5 class="font-bold uppercase text-gray-900">Administrative Report Dashboard: {{ $report_title }}</h5>
								</div>
								<div class="errors">
									 @if (session()->has('formmessage'))
										  <div class="alert alert-success">
										  {{ session('message') }}
										  </div>
									 @endif
								</div>
								
								<!--
								<div class="p-5">
									 <table class="w-full p-5 text-gray-700">
										  <thead>
												<tr>
												  <th class="text-left text-gray-900">
													 <button wire:click="viewNewHerdForm()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Add New</button>
												  </th>
												</tr>
										  </thead>
										  <tbody>
										  </tbody>
									 </table>
								</div>
								-->

								<!--Divider-->
								<!--Divider-->
								@if($showRepTable)
									<div class="p-5">
										@if(count($repAdminInfos) > 0 )
											<table class='table-auto  mx-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2"> Report No</br>  </br> </th>
														<th class="font-semibold text-sm uppercase px-4 py-2"> Title </th>
														<th class="font-semibold text-sm uppercase px-4 py-2"> Gist</th>
														<th class="font-semibold text-sm uppercase px-4 py-2"> Uploaded By</th>
														<th class="font-semibold text-sm uppercase px-4 py-2"> Uploaded On</th>
														<th class="font-semibold text-sm uppercase px-4 py-2"> Notes </br> </th>
														<th class="font-semibold text-sm uppercase px-4 py-2"> Action</th>
													</tr>
												</thead>
												<tbody>
													@foreach($repAdminInfos as $row)
														<tr>
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->report_id }} 
															</td>
															 
															<td class="text-sm text-gray-900" align="left">
															 {{ $row->report_title }} 
															</td>
															
															<td class="text-sm text-gray-900" align="left">
															 {{ $row->report_gist }} 
															</td>
															
															<td class="text-sm text-gray-900" align="left">
															 {{ $row->uploaded_by }} 
															</td>
															
															<td class="text-sm text-gray-900" align="left">
															 {{ $row->date_uploaded }} 
															</td>
															
															<td class="text-sm text-gray-900" align="left">
															 {{ $row->notes }} 
															</td>
															
															@if($row->filename !=  null)
																<?php $file = $row->path.'/'.$row->filename; ?>
																	<td class="px-3 py-2 text-sm text-gray-900">
																		<button wire:click="downloadRep({{$row->adminreport_id}})" class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal py-2 px-2  mx-3 rounded">View</button>
																	</td>
															@else
																<td class="px-2 py-2 text-center text-sm text-gray-900">
																	-
																</td>
															@endif
														</tr>
													@endforeach
												</tbody>
											</table>
										@else
											<table class='table-auto  mx-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2"> Nothing to show</th>
													</tr>
												</thead>
											</table>
										@endif
									</div>
								@endif	

								@if($showSoundCertTable)
									<div class="p-5">
										@if(count($goatSoundCertNull) > 0 )										
											<div class="p-2">
												<div class="flex flex-row flex-wrap flex-grow mt-2">									 
													<div class="w-full">		
														<livewire:common.goatlist-datatable
															searchable="goat_id, gender, source, inducted_date, created_at"
															exportable
														/>
													</div>
												</div>
											</div>
										@else
											<table class='table-auto  mx-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2"> Nothing to show</th>
													</tr>
												</thead>
											</table>
										@endif
									</div>
									@include('livewire.administration.adminReportForm')
									@include('livewire.goats.certSoundnessForm')
								@endif									
								
								<!--Divider-->
								<!--Divider-->

								<!-- insert table -->
								</br></br>
								@if($showAdminRepForm)
									@include('livewire.administration.adminReportForm')
								@endif

							</div>
						</div>
					</div>
					<!--/ Console Content-->
				</div>
			</div>
		</div>
	</div>
</div>
