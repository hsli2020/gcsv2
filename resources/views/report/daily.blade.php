<x-layouts.app title="Daily Report">
    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <form method="POST" action="{{ route('report.daily.download') }}">
                            <label>Select Date: </label>
                            <input type="date" name="date" class="input border w-[15em] mx-2" value="{{ $date }}">
                            <button type="submit" class="btn btn-outline">Query</button>
                            <button type="button" class="btn">Download</button>
                        </form>
                    </div>

                    <table id="report" class="table border border-base-content/5">
                    <tr>
                        <th rowspan="3" class="border border-gray-300">No.</th>
                        <th rowspan="3" class="border border-gray-300">Project Name</th>
                        <th rowspan="3" class="border border-gray-300">Date</th>
                        <th colspan="2" rowspan="2" class="border border-gray-300">Capacity<br>(kW)</th>
                        <th colspan="2" class="border border-gray-300">Budget Production</th>
                        <th colspan="2" class="border border-gray-300">Month-to-Date</th>
                        <th colspan="3" class="border border-gray-300">Daily Energy Production</th>
                        <th colspan="3" class="border border-gray-300">Month-to-date Performance</th>
                    </tr>
                    <tr>
                        <th class="border border-gray-300">Monthly Budget</th>
                        <th class="border border-gray-300">IE POA Insolation</th>
                        <th class="border border-gray-300">Total Energy</th>
                        <th class="border border-gray-300">Total Insolation</th>
                        <th class="border border-gray-300">Daily Expected</th>
                        <th class="border border-gray-300">Measured Production</th>
                        <th class="border border-gray-300">Measured POA Insolation</th>
                        <th class="border border-gray-300">Actual /Budget</th>
                        <th class="border border-gray-300">Actual /Expected</th>
                        <th class="border border-gray-300">Weather Performance</th>
                    </tr>
                    <tr>
                        <th class="border border-gray-300">AC</th>
                        <th class="border border-gray-300">DC</th>
                        <th class="border border-gray-300">kWh</th>
                        <th class="border border-gray-300">kWh/m<sup>2</sup></th>
                        <th class="border border-gray-300">kWh</th>
                        <th class="border border-gray-300">kWh/m<sup>2</sup></th>
                        <th class="border border-gray-300">kWh</th>
                        <th class="border border-gray-300">kWh</th>
                        <th class="border border-gray-300">kWh/m<sup>2</sup></th>
                        <th class="border border-gray-300">%</th>
                        <th class="border border-gray-300">%</th>
                        <th class="border border-gray-300">%</th>
                    </tr>

                    @foreach ($report as $id => $data)
                    <tr>
                        <td class="border border-gray-300">{{ $loop->iteration }}</td>
                        <td class="border border-gray-300"><a href="/project/detail/{{ $id }}" target="_blank">{{ $data['Project_Name'] }}</a></td>
                        <td class="border border-gray-300">{{ $data['Date'] }}</td>
                        <td class="border border-gray-300">{{ $data['Capacity_AC'] }}</td>
                        <td class="border border-gray-300">{{ $data['Capacity_DC'] }}</td>
                        <td class="border border-gray-300">{{ $data['Monthly_Budget'] }}</td>
                        <td class="border border-gray-300">{{ $data['IE_Insolation'] }}</td>
                        <td class="border border-gray-300">{{ $data['Total_Energy'] }}</td>
                        <td class="border border-gray-300">{{ $data['Total_Insolation'] }}</td>
                        <td class="border border-gray-300">{{ $data['Daily_Expected'] }}</td>
                        <td class="border border-gray-300">{{ $data['Measured_Production'] }}</td>
                        <td class="border border-gray-300">{{ $data['Measured_Insolation'] }}</td>
                        <td class="border border-gray-300">{{ $data['Actual_Budget'] }}</td>
                        <td class="border border-gray-300">{{ $data['Actual_Expected'] }}</td>
                        <td class="border border-gray-300">{{ $data['Weather_Performance'] }}</td>
                    </tr>
                    @endforeach
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
