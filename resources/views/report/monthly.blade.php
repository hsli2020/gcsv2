<x-layouts.app title="Monthly Report">

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <form method="POST" action="{{ route('report.monthly.download') }}">
                            <label>Select Month: </label>
                            <input type="date" name="month" class="input border mx-2 w-[16em]">
                            <button type="submit" class="btn btn-outline">Query</button>
                            <button type="button" class="btn">Download</button>
                        </form>
                    </div>

                    <table id="report" class="table border border-base-content/5">
                    <tr>
                        <th rowspan="2" class="border border-gray-300">Project</th>
                        <th rowspan="2" class="border border-gray-300">Month-Year</th>
                        <th colspan="2" class="border border-gray-300">Insolation</th>
                        <th colspan="3" class="border border-gray-300">Energy Production</th>
                        <th colspan="3" class="border border-gray-300">Performance</th>
                    </tr>
                    <tr>
                        <th class="border border-gray-300">Actual<br>[kWh/m<sup>2</sup>]</th>
                        <th class="border border-gray-300">Reference<br>[kWh/m<sup>2</sup>]</th>
                        <th class="border border-gray-300">Measured<br>[kWh]</th>
                        <th class="border border-gray-300">Expected<br>[kWh]</th>
                        <th class="border border-gray-300">Budget<br>[kWh]</th>
                        <th class="border border-gray-300">Actual<br>Budget</th>
                        <th class="border border-gray-300">Actual<br>Expected</th>
                        <th class="border border-gray-300">Weather<br>Performance</th>
                    </tr>

                    @foreach ($report as $id => $data)
                    <tr>
                        <td class="border border-gray-300">
                          <a href="/project/detail/{{ $id }}" target="_blank">{{ $data['Project_Name'] }}</a>
                        </td>
                        <td class="border border-gray-300">{{ $data['Date'] }}</td>
                        <td class="border border-gray-300">{{ $data['Insolation_Actual'] }}</td>
                        <td class="border border-gray-300">{{ $data['Insolation_Reference'] }}</td>
                        <td class="border border-gray-300">{{ $data['Energy_Measured'] }}</td>
                        <td class="border border-gray-300">{{ $data['Energy_Expected'] }}</td>
                        <td class="border border-gray-300">{{ $data['Energy_Budget'] }}</td>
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
