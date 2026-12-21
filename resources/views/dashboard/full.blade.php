<x-layouts.app>
    @php
    function tableCell($row, $key, $class)
    {
        $styles = [
            'WARN-1' => 'font-bold text-blue-500',
            'WARN-2' => 'font-bold text-purple-500',
            'WARN-3' => 'font-bold text-red-500',
            'WARN-4' => 'bg-red-500 text-white',
        ];

        $bg = '';
        if (isset($row->error[$key])) {
            $level = $row->error[$key];
            $bg = $styles[$level] ?? '';
        }
        return "<td class='border border-gray-300 $bg $class'>{$row->$key}</td>";
    }
    @endphp

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @include('dashboard.statsbox')

                    <!-- snapshot -->
                    <table class="table border border-base-content/5">
                    <thead>
                    <tr class="bg-gray-100">
                      <th class="border border-gray-300 text-black text-center sortcol">Site</th>
                      <th class="border border-gray-300 text-black text-center">Chart</th>
                      <th class="border border-gray-300 text-black text-center sortcol">GC PI</th>
                      <th class="border border-gray-300 text-black text-center sortcol">Project Size<br>(AC)</th>
                      <th class="border border-gray-300 text-black text-center sortcol">Total Inverter<br>Power (kW)</th>
                      <th class="border border-gray-300 text-black text-center sortcol">Irradiance<br>(W/m<sup>2</sup>)</th>
                      <th class="border border-gray-300 text-black text-center sortcol">Inverters<br>Generating</th>
                      <th class="border border-gray-300 text-black text-center sortcol">Devices<br>Communicating</th>
                      <th class="border border-gray-300 text-black text-center sortcol">Data Received<br>(Time Stamp EST)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($data['rows'] as $row)
                    <tr>
                      <td class="border border-gray-300">
                        <a href="/project/details/{{ $row->project_id }}" target="_blank">{{ $row->project_name }}</a>

                        @if (isset($row->camera_link))
                          <a href="{{ $row->camera_link }}" target="_blank" class="float-right">
                            <i class="fa fa-camera"></i>
                          </a>
                        @endif

                        @if ($host != 'GCS-AWS-New')
                          @if (isset($row->camera))
                            <a href="/project/camera/{{ $row->project_id }}" target="_blank" class="float-right">
                              <i class="fa fa-camera"></i>
                            </a>
                          @endif

                          @if ($row->project_id == 45)
                            @if (auth['id'] != 10) {-- northwind is not allowed to see newboro4 --}
                              <a href="/project/newboro4" target="_blank" class="float-right">
                                <i class="fa fa-camera"></i>
                              </a>
                            @endif
                          @endif
                        @endif
                      </td>

                      <td class="border border-gray-300 text-center">
                        <a href="/project/chart/{{ $row->project_id }}" target="_blank">
                          <i class="fa fa-bar-chart"></i>
                        </a>
                      </td>

                      {!! tableCell($row, 'GCPR',                  'text-right') !!}
                      {!! tableCell($row, 'project_size_ac',       'text-center') !!}
                      {!! tableCell($row, 'current_power',         'text-right') !!}
                      {!! tableCell($row, 'irradiance',            'text-right') !!}
                      {!! tableCell($row, 'inverters_generating',  'text-center') !!}
                      {!! tableCell($row, 'devices_communicating', 'text-center') !!}
                      {!! tableCell($row, 'last_com',              'text-center') !!}
                    </tr>
                    @endforeach
                    </tbody>
                    </table>
                    <!-- /snapshot -->

                </div>
            </div>
        </div>
    </div>

    @push('meta')
        <meta http-equiv="refresh" content="30">
    @endpush
</x-layouts.app>
