<div>
	{{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
	{{-- Do your work, then step back. --}}
	<!--Container-->
	<div class="container w-full mx-auto pt-20">
		<div class="w-full px-4 md:px-0 md:mt-8 mb-16 text-gray-800 leading-normal">
			<!--Console Content-->
			<div class="flex flex-wrap">
				@include('livewire.common.reagents.flexwrapReagents')
			</div>
			<!--End of Console content-->
			
			<!--Divider-->
			<hr class="border-b-2 border-gray-600 my-2 mx-2">
			<!--Divider-->
			<div class="flex flex-row flex-wrap flex-grow mt-2">
				<!-- Left Panel Graph Card-->
				<div class="w-full md:w-2/5 p-3">
					<div class="bg-orange-100 border border-gray-800 rounded shadow">
						<div class="border-b border-gray-800 p-3">
							<h5 class="font-bold uppercase text-gray-600">{{ $left_panel_title }}</h5>
						</div>
						<div class="p-5">
							@if($showNewReagentEntry)
								@include('livewire.common.reagents.newReagentForm')
							@endif
							@if($showRemakeReagentEntry)
								@include('livewire.common.reagents.remakeReagentForm')
							@endif
						</div>
						<canvas id="chartjs-7" class="chartjs" width="undefined" height="undefined"></canvas>
					</div>
				</div>
				<!-- / End of Left Panel Graph Card-->
				<!-- Right Panel Graph Card-->
				<div class="w-full md:w-3/5 p-3">
					<div class="bg-purple-100 border border-gray-800 rounded shadow">
						<div class="border-b border-gray-800 p-3">
							<h5 class="font-bold uppercase text-gray-600">{{ $right_panel_title }}</h5>
						</div>
						<div class="p-2">
							<!--Divider-->
							<div class="p-2">
								<div class="flex flex-row flex-wrap flex-grow mt-2">									 
									<div class="w-full">	
										@if($showNewReagentEntry)									
											<livewire:common.inventory.inventory-search
												searchable="pack_mark_code, name, catalog_id"
												exportable
											/>
										@endif
										@if($showRemakeReagentEntry)
											<livewire:common.inventory.reagent-search
												searchable="name, nickname, madeby_id"
												exportable
											/>
										@endif
									</div>
								</div>
							</div>
							<!-- insert table -->
							<table class="w-full p-5 text-gray-700">
								<tbody>
								</tbody>
							</table>
							<canvas id="chartjs-0" class="chartjs" width="undefined" height="undefined"></canvas>
						</div>
					</div>
				</div>
			</div>
			<!--/ Console Content-->
		</div>
	</div>
	<!--/container-->
</div>
