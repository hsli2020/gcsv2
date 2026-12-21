<!-- statsbox -->
<div class="flex mb-4">
  <div class="mr-2 w-1/5">
    <div class="flex justify-between border-5 border-gray-200">
      <div class="fa fa-area-chart text-blue-300 px-3 py-4" style="font-size:54px"></div>
      <div class="text-right p-3">
        <div class="text-2xl mb-1">{{ $data['total']['project_size_ac'] }}</div>
        <div class="label text-sm">Total Project Size KWAC</div>
      </div>
    </div>
  </div>

  <div class="mr-2 w-1/5">
    <div class="flex justify-between border-5 border-gray-200">
      <div class="fa fa-bar-chart text-green-300 px-3 py-4" style="font-size:54px"></div>
      <div class="text-right p-3">
        <div class="text-2xl mb-1">{{ count($data['rows']) }}</div>
        <div class="label text-sm">Total Number of Projects</div>
      </div>
    </div>
  </div>

  <div class="mr-2 w-1/5">
    <div class="flex justify-between border-5 border-gray-200">
      <div class="fa fa-line-chart text-cyan-300 px-3 py-4" style="font-size:54px"></div>
      <div class="text-right p-3">
        <div class="text-2xl mb-1">{{ $data['total']['current_power'] }}</div>
        <div class="label text-sm">Total Current Power</div>
      </div>
    </div>
  </div>

  <div class="mr-2 w-1/5">
    <div class="flex justify-between border-5 border-gray-200">
      <div class="fa fa-pie-chart text-orange-300 px-3 py-4" style="font-size:54px"></div>
      <div class="text-right p-3">
        <div class="text-2xl mb-1">{{ $data['total']['average_irradiance'] }}</div>
        <div class="label text-sm">Average Irradiance, w/m<sup>2</sup></div>
      </div>
    </div>
  </div>

  <div class="mr-0 w-1/5">
    <div class="flex justify-between border-5 border-gray-200">
      <div class="fa fa-align-left text-lime-300 px-3 py-4" style="font-size:54px"></div>
      <div class="text-right p-3">
        <div class="text-2xl mb-1">{{ $data['total']['performance'] }}</div>
        <div class="label text-sm">Production, Performance %</div>
      </div>
    </div>
  </div>
</div>
<!-- /statsbox -->
