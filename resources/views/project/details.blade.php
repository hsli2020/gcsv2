<x-layouts.app title="Detailed Site Information">
    @php
    @endphp

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                  <table class="table mb-5">
                    <tr>
                      <td width="20%" class="py-1"><b>Project Name:</b></td>
                      <td width="80%" class="py-1">{{ $project->name }}</td>
                    </tr>
                    <tr>
                      <td width="20%" class="py-1"><b>Month-Year</b></td>
                      <td width="80%" class="py-1">{{ $today }}</td>
                    </tr>
                    <tr>
                      <td width="20%" class="py-1"><b>Time:</b></td>
                      <td width="80%" class="py-1">{{ $now }}</td>
                    </tr>
                  </table>


                  <table class="table">
                    <tr class="bg-gray-100">
                      <th colspan="4">Project Details</th>
                    </tr>
                    <tr>
                      <td width="20%" class="py-1">&nbsp;</td>
                      <td width="35%" class="py-1">AC Size, kW</td>
                      <td width="25%" class="py-1">{{ $details['ac_size'] }}</td>
                      <td width="20%" class="py-1">&nbsp;</td>
                    </tr>
                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">DC Size, kW</td>
                      <td class="py-1">{{ $details['dc_size'] }}</td>
                      <td class="py-1">&nbsp;</td>
                    </tr>
                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Address</td>
                      <td class="py-1">{{ $details['address'] }}</td>
                      <td class="py-1">&nbsp;</td>
                    </tr>
                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Inverter Type</td>
                      <td class="py-1">{{ $details['inverter_type'] }}</td>
                      <td class="py-1">&nbsp;</td>
                    </tr>
                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Number of Inverters</td>
                      <td class="py-1">{{ $details['num_of_inverters'] }}</td>
                      <td class="py-1">&nbsp;</td>
                    </tr>
                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Number of EnvKit</td>
                      <td class="py-1">{{ $details['num_of_envkits'] }}</td>
                      <td class="py-1">&nbsp;</td>
                    </tr>
                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Number of GenMeter</td>
                      <td class="py-1">{{ $details['num_of_genmeters'] }}</td>
                      <td class="py-1">&nbsp;</td>
                    </tr>

                    <tr class="bg-gray-100">
                      <th>Production Detail</th>
                      <th colspan="3">Historical Reading</th>
                    </tr>

                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Yesterday's Total Production, kWh</td>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">{{ $details['yesterday']['prod'] }}</td>
                    </tr>

                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Yesterday's Total Insolation, W/m<sup>2</sup></td>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">{{ $details['yesterday']['inso'] }}</td>
                    </tr>

                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Month-to-date's Total Production, kWh</td>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">{{ $details['month-to-date']['prod'] }}</td>
                    </tr>

                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Month-to-date's Total Insolation, W/m<sup>2</sup></td>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">{{ $details['month-to-date']['inso'] }}</td>
                    </tr>

                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Today's Total Production, kWh</td>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">{{ $details['today']['prod'] }}</td>
                    </tr>

                    <tr>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">Today's Total Insolation, W/m<sup>2</sup></td>
                      <td class="py-1">&nbsp;</td>
                      <td class="py-1">{{ $details['today']['inso'] }}</td>
                    </tr>
                  </table>


                  <!-- dev start -->

                  <!-- Gen Meter -->
                  <table class="table">
                    <tr class="bg-gray-100">
                      <th>Meter Generation</th>
                      <th>Current Reading</th>
                      <th colspan="5"></th>
                    </tr>
                    <tr style="border-top: 1px solid lightgray;">
                      <th>Meter Number</th>
                      <th>kW</th>
                      <th>VLA, Volts</th>
                      <th>VLB, Volts</th>
                      <th>VLC, Volts</th>
                    </tr>
                    @foreach ($details['genmeters'] as $code => $genmeter)
                    <tr data-code="{{ $code }}" style="border-top: 1px solid lightgray;">
                      <td class="py-1">Meter {{ $loop->iteration }}</td>
                      <td class="py-1">{{ $genmeter['kvar'] }}</td>
                      <td class="py-1">{{ $genmeter['vla'] }}</td>
                      <td class="py-1">{{ $genmeter['vlb'] }}</td>
                      <td class="py-1">{{ $genmeter['vlc'] }}</td>
                    </tr>
                    @endforeach
                  </table>

                  <!-- Weather Station -->
                  <table class="table">
                    <tr class="bg-gray-100">
                      <th>Weather Station</th>
                      <th>Current Reading</th>
                      <th colspan="5"></th>
                    </tr>
                    <tr style="border-top: 1px solid lightgray;">
                      <th>Weather Station Number</th>
                      <th>Insolation, W/m<sup>2</sup></th>
                      <th>Ambient Temperature, C</th>
                      <th colspan="4"></th>
                    </tr>
                    @foreach ($details['envkits'] as $code => $envkit)
                    <tr data-code="{{ $code }}" style="border-top: 1px solid lightgray;">
                      <td class="py-1">WS {{ $loop->iteration }}</td>
                      <td class="py-1">{{ $envkit['inso'] }}</td>
                      <td class="py-1">{{ $envkit['oat'] }}</td>
                      <td class="py-1" colspan="4"></th>
                    </tr>
                    @endforeach
                  </table>

                  <!-- Inverters -->
                  <table class="table">
                    @if (isset($details['inverters']))
                    <tr class="bg-gray-200">
                      <th>Inverter Data</th>
                      <th>Current Reading</th>
                      <th colspan="5"></th>
                    </tr>
                    @endif

                    <tr style="border-top: 1px solid lightgray;">
                      <th>Inverter Number</th>
                      <th>Power, kW</th>
                      <th>VLA, Volts</th>
                      <th>VLB, Volts</th>
                      <th>VLC, Volts</th>
                      <th>Status</th>
                      <th>Inverter IP</th>
                    </tr>

                    @php $sum = 0; @endphp
                    @foreach ($details['inverters'] as $code => $inverter)
                    @php $sum += $inverter['power']; @endphp
                    <tr data-code="{{ $code }}" style="border-top: 1px solid lightgray;">
	                  <td class="py-1">
                        @if (isset($inverter['label']))
                          {{ $inverter['label'] }}
                        @else
                          Inverter {{ $loop->iteration }}
                        @endif

                        @if (isset($inverter['combiner']))
                        <a style="text-decoration: none;" class="w3-text-red w3-border w3-padding-tiny w3-border-red"
	                      href="/project/combiner/{{ $project->id }}-{{ $inverter['number'] }}"
	                      target="_blank">Combiner</a>
                        @endif
                      </td>
                      <td class="py-1">{{ $inverter['power'] }}</td>
                      <td class="py-1">{{ $inverter['vla'] }}</td>
                      <td class="py-1">{{ $inverter['vlb'] }}</td>
                      <td class="py-1">{{ $inverter['vlc'] }}</td>
                      <td class="py-1">{{ $inverter['status'] }}</td>
                      <td class="py-1">{{ $inverter['ip'] }}</td>
                    </tr>
                    @endforeach

                    <tr style="border-top: 1px solid lightgray;">
                      <td>Total</td>
                      <td colspan=6>{{ $sum }}</td>
                    </tr>
                  </table>

                </div>
            </div>
        </div>
    </div>

</x-layouts.app>
