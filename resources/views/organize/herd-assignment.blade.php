@extends('layouts.nGlobal')
@section('content')
   {{-- Do your work, then step back. --}}
	{{-- Because she competes with no one, no one can compete with her. --}}
	<!--Container-->
	<div class="container min-h-screen mx-auto pt-20">
		<div class="w-full px-4 md:px-0 md:mt-8 mb-16 text-gray-800 leading-normal">
			<!--Console Content-->
			<div class="flex flex-wrap">
			</div>
			<!--End of Console content-->
			
			<!--Divider-->
			<hr class="border-b-2 border-gray-600 my-2 mx-4">
			<!--Divider-->
			
			<div class="flex flex-row flex-wrap flex-grow mt-2">
				<!-- Left Panel Graph Card-->
				<div class="w-full md:w-full p-3">
					<div class="bg-orange-100 border border-gray-800 rounded shadow">
						<div class="border-b border-gray-800 p-3">
							<h5 class="font-bold uppercase text-gray-900">Current Assigned Herds Group</h5>
						</div>
						<div class="errors">
							<div class="alert alert-success mx-10">
							</div>
						</div>

						<div class="p-5">
							{!! Form::open(['method' => 'POST', 'route' => ['herd-assignment.store']]) !!}
								<table class='table-auto mx-auto w-full whitespace-nowrap rounded-lg bg-white divide-y divide-red-700 overflow-hidden'>
									<thead class="bg-gray-900">
										<tr class="text-white text-left">
											<th class="font-semibold text-sm uppercase px-6 py-2"> Group User Name </th>
											<th class="font-semibold text-sm uppercase px-6 py-2"> Herd </th>
											<th class="font-semibold text-sm uppercase px-6 py-2"> Tenure Start </th>
											<th class="font-semibold text-sm uppercase px-6 py-2"> Valid Till </th>
											<th class="font-semibold text-sm uppercase px-6 py-2"> New Validity </th>
										</tr>
									</thead>
									<?php 
										$yesClass = "px-6 py-2 text-sm text-gray-900 bg-green-200 border-b border-gray-900";
										$noClass =  "px-6 py-2 text-sm text-gray-900 bg-red-200   border-b border-gray-900";
									?>
									@if( count($asHerd) > 0 )
										<tbody>
											@foreach($asHerd as $xcd)
												<tr class="border-b border-red-400">
													<td rowspan="{{ count($activeHerds) }}"class="px-6 py-2 text-lg font-bold text-red-900 ">
													{{ $xcd['name'] }} 
													</td>
													<?php  $user_id = $xcd['member_id']; unset($xcd['name']); unset($xcd['member_id']); ?>
													@foreach($xcd as $xcf)
														@if($xcf['allowed'] == "yes")
																<td class="bg-green-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400">{{ $xcf['title'] }}</td>
																<td class="bg-green-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400">{{ date('d-m-Y', strtotime($xcf['tenure_start_date'])) }}</td>
																<td class="bg-green-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400">{{ date('d-m-Y', strtotime($xcf['tenure_end_date'])) }}</td>
																<td class=" bg-green-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400">
																	<input class="shadow disabled appearance-none border rounded 
																	w-20% py-2 px-3 text-gray-900 leading-tight focus:outline-none 
																	focus:shadow-outline"
																	wire:model="validity_.{{ $user_id.'_'.$xcf['herd_id'] }}"															
																	id="validity_{{ $user_id.'_'.$xcf['herd_id'] }}" 
																	name="validity_{{ $user_id.'_'.$xcf['herd_id'] }}" 
																	type="date" placeholder="validity">
																	</td>
															<tr class="border-b border-red-900">
														@else
																<td class="bg-red-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400">{{ $xcf['title'] }}</td>
																<td class="bg-red-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400"> - </td>
																<td class="bg-red-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400"> - </td>
																<td class=" bg-red-200 px-6 py-2 text-sm text-gray-900 border-b border-gray-400">
																	<input class="shadow disabled appearance-none border rounded 
																	w-20% py-2 px-3 text-gray-900 leading-tight focus:outline-none 
																	focus:shadow-outline"
																	wire:model="validity_.{{ $user_id.'_'.$xcf['herd_id'] }}"															
																	id="validity_{{ $user_id.'_'.$xcf['herd_id'] }}" 
																	name="validity_{{ $user_id.'_'.$xcf['herd_id'] }}" 
																	type="date" placeholder="validity">
																	</td>
															<tr class="border-b border-green-900">
														@endif
													@endforeach
												</tr>
											@endforeach
										</tbody>
									@else
										<tbody>
											<tr>
												<td class="text-sm text-gray-900">
													Users Have Not Been Assigned any Herds
												</td>
											</tr>
										</tbody>
									@endif
								</table>
								</br>
								<label class="error text-orange-900 text-sm font-normal pt-0 mb-0" for="usercode">
									@error('validity_') <span class="error">{{ $message }}</span> @enderror
								</label>
									
								</br>
								<label class="text-sm text-gray-900">
									@hasanyrole('herdmanager')
										<button type="submit"
											class="bg-blue-500  w-20 hover:bg-blue-800 
											text-white font-normal py-2 px-2 mx-3 rounded">
											Update
										</button>
									@endhasanyrole
								</label>
								<canvas id="chartjs-7" class="chartjs" width="undefined" height="9"></canvas>
							{!! Form::close() !!}	
						</div>		
					</div>
				</div>
			</div>
			<!--/ Console Content-->
		</div>
	</div>
</div>
