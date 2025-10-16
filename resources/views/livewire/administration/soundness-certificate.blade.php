<div>
	<div class="container w-full mx-auto pb-20 pt-20">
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
					</div>
					<!-- End of Console Content-->

					<!--Divider-->
					<div class="flex flex-row flex-wrap flex-grow mt-2">
						<!-- Left Panel Graph Card-->
						<div class="w-full md:w-full p-3">
							<div class="bg-orange-100 border border-gray-800 rounded shadow">
								<div class="border-b border-gray-800 p-3">
									 <h5 class="font-bold uppercase text-gray-900">Dashboard: {{ $report_title }}</h5>
								</div>
								<div class="errors">
									 @if (session()->has('formmessage'))
										  <div class="alert alert-success">
										  {{ session('message') }}
										  </div>
									 @endif
								</div>
								
								<div class="p-5">
									 <table class="table-fixed w-full p-5 text-gray-700 shadow-lg 
														mt-2 rounded border-separate border-spacing-y-7">
										  <thead>
										  		<tr>
													<td class="text-sm text-gray-900" align="left">
														Enter Goat ID
													</td>
													<td colspan="7" class="text-sm text-gray-900">
														<input wire:model.lazy="soundcertGoatId"
															class="w-1/4 rounded border-1 
															border-green-700 bg-orange-200 py-2 px-3 mx-3 outline-none 
															transition-all duration-200 
															ease-linear focus:placeholder:opacity-100 
															data-[te-input-state-active]:placeholder:opacity-100 
															motion-reduce:transition-none dark:text-neutral-200 
															dark:placeholder:text-neutral-200 
															[&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
															id="searchGoatId"
															placeholder="Enter Goat ID">						 
													</td>	
												</tr>
										  </thead>
										  <tbody>
											@if($showOptions)
												<tr>
													<td>
														Select
													</td>
													<td colspan="7" class="text-left text-gray-900">
														<button wire:click="viewSoundCertPartA()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Part A - F</button>
														<button wire:click="viewSoundCertPartB()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Part G - K</button>
														<button wire:click="viewSoundCertPartC()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Part L - R</button>
														<button wire:click="viewSoundCertPartD()" class="bg-green-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Part S - W</button>
														<button wire:click="viewSoundCertPartE()" class="bg-pink-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Reps 1 - 5</button>
														<button wire:click="viewSoundCertPartF()" class="bg-pink-800 w-22 hover:bg-blue-800 text-white font-normal py-2 px-4 mx-3  rounded">Reps 6 - 10</button>
													</td>
												</tr>
											@endif
										  </tbody>
									 </table>
								</div>
								
								<!--Divider-->
								<!--Divider-->
								@if($showRepTableA)
									<div class="p-5 overflow-x-auto">
										@if(count($goatSoundCertAll) > 0 )
											<table class='table-auto overflow-x-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2">Goat ID</br>Uploaded By</br>On </th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Bi-Later Symm</br></th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Eyes</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Mouth</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Nasal</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">PLT</br></th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Cardio</br> Vascular</th>
														
													</tr>
												</thead>
												<tbody>
													@foreach($goatSoundCertAll as $row)
														<tr class="border-b border-red-400">
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->goat_id }} </br> {{ $row->entered_by }} </br> {{ date('d-m-Y', strtotime($row->created_at)) }}
															</td>
															 
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->bilateral_symmetry as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->eyes as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->mouth as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->nasal as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->pharynx_larynx_trachea as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>

															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->cardio_vascular as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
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

								@if($showRepTableB)
									<div class="p-5 overflow-x-auto">
										@if(count($goatSoundCertAll) > 0 )
											<table class='table-auto overflow-x-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2">Goat ID</br>Uploaded By</br>On </th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Pulmonary</th>							
														<th class="font-semibold text-sm uppercase px-4 py-2">Digestive</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Genital</br>Urinary</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">integument</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">mucoskel</br>vertbral</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">mucoskel</br>limbs</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">mucoskel</br>gait</th>
													</tr>
												</thead>
												<tbody>
													@foreach($goatSoundCertAll as $row)
														<tr class="border-b border-red-400">
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->goat_id }} </br> {{ $row->entered_by }} </br> {{ date('d-m-Y', strtotime($row->created_at)) }}
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->pulmonary as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>

															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->digestive as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->genital_urinary as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->integument as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>		
															<td class="text-sm text-gray-900" align="left">
															{{ ucfirst($row->mucoskel_vertbral) }}
															</td>
															<td class="text-sm text-gray-900" align="left">
															{{ ucfirst($row->mucoskel_limbs) }}
															</td>
															<td class="text-sm text-gray-900" align="left">
															{{	ucfirst($row->mucoskel_gait) }}
															</td>
															
																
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


								@if($showRepTableC)
									<div class="p-5 overflow-x-auto">
										@if(count($goatSoundCertAll) > 0 )
											<table class='table-auto overflow-x-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2">Goat ID</br>Uploaded By</br>On </th>
														<th class="font-semibold text-sm uppercase px-4 py-2">vices</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">nervous</br>system</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">hoof</br>health</th>
														<th class="font-semibold text-sm uppercase px-4 py-2"></br>Other</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">trypanosomiasis</br></th>
														<th class="font-semibold text-sm uppercase px-4 py-2">babesiosis</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">endo_parasites</th>
													</tr>
												</thead>
												<tbody>
													@foreach($goatSoundCertAll as $row)
														<tr class="border-b border-red-400">
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->goat_id }} </br> {{ $row->entered_by }} </br> {{ date('d-m-Y', strtotime($row->created_at)) }}
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->vices as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->nervous_system as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->hoof_health as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>	
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->any_other1 as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>														 
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->trypanosomiasis as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->babesiosis as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->endo_parasites as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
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

								@if($showRepTableD)
									<div class="p-5 overflow-x-auto">
										@if(count($goatSoundCertAll) > 0 )
											<table class='table-auto overflow-x-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2">Goat ID</br>Uploaded By</br>On </th>
														<th class="font-semibold text-sm uppercase px-4 py-2">skin</br>scrapping</br>test</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">vaccines</br>teanus</br></th>
														<th class="font-semibold text-sm uppercase px-4 py-2">vaccines</br>rabies</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">vaccines</br>others</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">hematology</br>tests</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">LFT</br>RFT</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">Other</th>
													</tr>
												</thead>
												<tbody>
													@foreach($goatSoundCertAll as $row)
														<tr class="border-b border-red-400">
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->goat_id }} </br> {{ $row->entered_by }} </br> {{ date('d-m-Y', strtotime($row->created_at)) }}
															</td>															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->skin_scrapping_test as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>

															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->vaccines_teanus as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->vaccines_rabies as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->vaccines_others as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->hematology_tests as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->lft_renal_func_test as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																@foreach ($row->any_other2 as $key => $val)
																{{ $key }}: {{ ucfirst($val) }} </br>
																@endforeach
															</td>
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
								
								@if($showRepTableE)
									<div class="p-5 overflow-x-auto">
										@if(count($goatSoundCertAll) > 0 )
											<table class='table-auto overflow-x-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2">Goat ID</br>Uploaded By</br>On </th>														
														<th class="font-semibold text-sm uppercase px-4 py-2">trypanosomrep</br></th>
														<th class="font-semibold text-sm uppercase px-4 py-2">babesiosisrep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">endoparasitrep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">skinscraprep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">tetanusrep</br></th>
													</tr>
												</thead>
												<tbody>
													@foreach($goatSoundCertAll as $row)
														<tr class="border-b border-red-400">
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->goat_id }} </br> {{ $row->entered_by }} </br> {{ date('d-m-Y', strtotime($row->created_at)) }}
															</td>
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->trypanosomrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->babesiosisrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->endoparasitrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															</td>
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->skinscraprep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															</td>
															
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->tetanusrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															</td>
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

								@if($showRepTableF)
									<div class="p-5 overflow-x-auto">
										@if(count($goatSoundCertAll) > 0 )
											<table class='table-auto overflow-x-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-gray-300 overflow-hidden'>
												<thead class="bg-gray-900">
													<tr class="text-white text-left">
														<th class="font-semibold text-sm uppercase px-6 py-2">Goat ID</br>Uploaded By</br>On </th>
														<th class="font-semibold text-sm uppercase px-4 py-2">rabiesrep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">otherrep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">hematologyrep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">lftrftrep</th>
														<th class="font-semibold text-sm uppercase px-4 py-2">other2rep</th>
													</tr>
												</thead>
												<tbody>
													@foreach($goatSoundCertAll as $row)
														<tr class="border-b border-red-400">
															<td class="text-sm px-5 text-gray-900" align="left">
															 {{ $row->goat_id }} </br> {{ $row->entered_by }} </br> {{ date('d-m-Y', strtotime($row->created_at)) }}
															</td>

															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->rabiesrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															
																
															</td>
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->otherrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>

																
															</td>
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->otherrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>
															</td>
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->lftrftrep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>

															</td>															
															<td class="text-sm text-gray-900" align="left">
																<button wire:click="downloadRep({{$row->other2rep}})" 
																class="bg-blue-500 w-20 hover:bg-blue-800 text-white font-normal 
																py-2 px-2  mx-3 rounded">Report</button>														
															</td>		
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
								<!--Divider-->
								<!--Divider-->
								<!-- insert table -->
								</br></br>
								@if($soundCertForm)
									@if($showSoundPartForm)
										@include('livewire.goats.certSoundnessForm')
									@endif
									
									@if($showAdminPartForm)
										@include('livewire.administration.adminReportForm')
									@endif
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
