<x-layouts.app title="Dashboard">
    @php
    function cell($row, $key, $unit)
    {
        $classes = '';
        return "<div class='text-center p-2 $classes'>{$row->$key} $unit</div>";
    }
    @endphp

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-3 text-gray-900">

                    @include('dashboard.statsbox')

                    <!-- snapshot -->
                    @php $count = 0; $x = 6; @endphp

                    <div class="grid grid-cols-6 gap-3">
                    @foreach ($data['rows'] as $row)
                        <div class="border border-gray-300 bg-gray-200 text-center">

                            @php $bg = "bg-gray-300"; @endphp

                            @if (($row->error['GCPR'] ?? '') == 'WARN-4')
                                @php $bg = "bg-red-400 text-white"; @endphp
                            @endif

                            @if (($row->error['inverters_generating'] ?? '') == 'WARN-4')
                                @php $bg = "bg-yellow-500 text-white"; @endphp
                            @endif

                            <!-- title -->
                            <div class="flex justify-between p-3 {{ $bg }} overflow-clip">
                                @if ($host != 'GCS-AWS')
                                    @if ($row->camera || $row->project_id == 9)
                                    <a href="/project/camera/{{ $row->project_id }}" target="_blank" class="float-left">
                                        <i class="fa fa-camera"></i>
                                    </a>
                                    @endif
                                @endif

                                <a href="/project/details/{{ $row->project_id }}" target="_blank" class="text-nowrap max-w-30 overflow-clip">
                                    <b>{{ $row->project_name }}</b>
                                </a>

                                <span class="text-right text-nowrap">{{ $row->project_size_ac }} kW&nbsp;</span>

                                <a href="/project/chart/{{ $row->project_id }}" target="_blank" class="float-right">
                                    <i class="fa fa-bar-chart"></i>
                                </a>
                            </div>
                            <!-- /title -->

                            <!-- reading -->
                            <div class="flex justify-between bg-gray-100 hover:bg-cyan-100">
                                {!! cell($row, 'GCPR', '') !!}
                                {!! cell($row, 'current_power', 'kW') !!}
                                {!! cell($row, 'irradiance', 'W/m<sup>2</sup>') !!}
                            </div>
                            <!-- /reading -->
                        </div>
<!--
                        @php $count += 1; @endphp
 
                        @if ($count % $x == 0)
                          </div>
                          <div class="p-3">
                        @endif
 
                        @if ($count % $x != 0)
                          </div>
                        @endif
-->
                    @endforeach
                    </div>
                    <!-- /snapshot -->

                </div>
            </div>
        </div>
    </div>

    @push('__meta')
        <meta http-equiv="refresh" content="30">
    @endpush
</x-layouts.app>
