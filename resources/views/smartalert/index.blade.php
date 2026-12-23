<x-layouts.app title="Smart Alert">
    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <form method="GET">
                            <label>Start Date</label>
                            <input type="date" class="input border w-[16em] mx-2" name="start" value="{{ $startDate }}">

                            <label>End Date</label>
                            <input type="date" class="input border w-[16em] mx-2" name="end" value="{{ $endDate }}">

                            <button type="submit" class="btn btn-outline">Query</button>
                        </form>
                    </div>

                    <table class="table border border-base-content/5">
                        <tr class="border border-gray-300 bg-gray-100">
                            <th width="1" class="border border-gray-300">#</th>
                            <th class="border border-gray-300 text-left">Project</th>
                            <th class="border border-gray-300">Total Alerts</th>
                            <th class="border border-gray-300">EnvKit Alerts</th>
                            <th class="border border-gray-300">Inverter Alerts</th>
                            <th class="border border-gray-300">GenMeter Alerts</th>
                            <th class="border border-gray-300">Combiner Alerts</th>
                            <th class="border border-gray-300">Last Updated</th>
                        </tr>

                        @foreach ($projects as $project)
                            @if ($project->totalAlerts > 0)
                            <tbody x-data="{ isVisible: false }">
                            <tr>
                                <td class="border border-gray-300 cursor-pointer" @click="isVisible = !isVisible">
                                    <i class="fa fa-chevron-right"></i>
                                </td>
                                <td class="border border-gray-300 text-left">{{ $project->name }}</td>
                                <td class="border border-gray-300 text-center">
                                    <span class="bg-yellow-300 px-2 py-0.5 rounded-full">{{ $project->totalAlerts }}</span>
                                </td>
                                <td class="border border-gray-300 text-center">{{ $project->envkitAlerts > 0 ? $project->envkitAlerts : '' }}</td>
                                <td class="border border-gray-300 text-center">{{ $project->inverterAlerts > 0 ? $project->inverterAlerts : '' }}</td>
                                <td class="border border-gray-300 text-center">{{ $project->genmeterAlerts > 0 ? $project->genmeterAlerts : '' }}</td>
                                <td class="border border-gray-300 text-center">{{ $project->combinerAlerts > 0 ? $project->combinerAlerts : '' }}</td>
                                <td class="border border-gray-300 text-center">{{ $project->lastAlertTime }}</td>
                            </tr>

                            <tr class="border border-gray-300" x-show="isVisible">
                                <td colspan="8" class="border border-gray-300">
                                <div class="fold-content">
                                    <table class="table-auto border-collapse border border-gray-300 w-full">
                                    <thead>
                                    <tr class="border border-gray-300 bg-gray-500 text-white">
                                        <th class="border border-gray-300">#</th>
                                        <th class="border border-gray-300">Time</th>
                                        <th class="border border-gray-300">Project</th>
                                        <th class="border border-gray-300">Device</th>
                                        <th class="border border-gray-300">Devcode</th>
                                        <th class="border border-gray-300">Alert</th>
                                        <th class="border border-gray-300">Message</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @foreach ($project->alerts as $alert)
                                    <tr class="hover:bg-gray-200">
                                        <td class="border border-gray-300">{{ $loop->iteration }}</td>
                                        <td class="border border-gray-300">{{ $alert->time }}</th>
                                        <td class="border border-gray-300">{{ $alert->project_name }}</th>
                                        <td class="border border-gray-300">{{ $alert->devtype }}</th>
                                        <td class="border border-gray-300">{{ $alert->devcode }}</th>
                                        <td class="border border-gray-300">{{ $alert->alert }}</th>
                                        <td class="border border-gray-300">{{ $alert->message }}</th>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                    </table>
                                </div>
                                </td>
                            </tr>
                            </tbody>
                            @endif
                        @endforeach
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
