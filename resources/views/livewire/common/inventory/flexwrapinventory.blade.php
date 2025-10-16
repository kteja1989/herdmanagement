<div class="container w-full mx-auto pt-20">
	<div class="w-full px-4 md:px-0 md:mt-8 mb-0 text-gray-800 leading-normal">
		<!--Console Content-->
		<div class="flex flex-wrap">
		    
			<!--Metric Card -->
			<div class="w-full md:w-1/3 xl:w-1/3 p-3">
				<div class="bg-orange-100 border border-gray-800 rounded shadow p-2">
					<div class="flex flex-row items-center">
						<div class="flex-shrink pr-4">
							<div class="rounded p-3 bg-green-600">
								<i wire:click="fineChemFormView()" class="fa fa-wallet fa-1x fa-fw fa-inverse"></i>
							</div>
						</div>
						<div class="flex-1 text-left md:text-center">
							<h5 class="font-bold uppercase text-gray-900">Add To Inventory</h5>
						</div>
					</div>
				</div>
			</div>
			
			<!--Metric Card -->
			<div class="w-full md:w-1/3 xl:w-1/3 p-3">
				<div class="bg-orange-100 border border-gray-800 rounded shadow p-2">
					<div class="flex flex-row items-center">
						<div class="flex-shrink pr-4">
							<div class="rounded p-3 bg-green-600">
								<i wire:click="consumptionFormView()" class="fa fa-wallet fa-1x fa-fw fa-inverse"></i>
							</div>
						</div>
						<div class="flex-1 text-left md:text-center">
							<h5 class="font-bold uppercase text-gray-900">Enter Consumption</h5>
						</div>
					</div>
				</div>
			</div>
			<!--/End Metric Card -->
			
			<!--Metric Card -->
			<div class="w-full md:w-1/3 xl:w-1/3 p-3">
				<div class="bg-orange-100 border border-gray-800 rounded shadow p-2">
					<div class="flex flex-row items-center">
						<div class="flex-shrink pr-4">
							<div class="rounded p-3 bg-green-600">
								<i wire:click="searchFormView()" class="fa fa-wallet fa-1x fa-fw fa-inverse"></i>
							</div>
						</div>
						<div class="flex-1 text-left md:text-center">
							<h5 class="font-bold uppercase text-gray-900">Search Inventory</h5>
						</div>
					</div>
				</div>
			</div>
			<!--/End Metric Card -->			
	    </div>
		<!-- End of Console Content-->
	</div>
</div>
