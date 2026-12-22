<x-layouts.app title="Budget Report">

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-4">
                        <form method="GET">
                            <label>Select Project: </label>
                            <select class="select border mx-2" name="id">
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" @if ($id == $project->id) selected @endif>{{ $project->name }}</option>
                            @endforeach
                            </select>
                            <button type="submit" class="btn">Query</button>
                        </form>
                    </div>

                    <table id="budget" class="table border border-base-content/5">
                        <tr class="bg-gray-200">
                          <th class="border border-gray-300">Name</th>
                          <th class="border border-gray-300">Year</th>
                          <th class="border border-gray-300">Month</th>
                          <th class="border border-gray-300">Budget</th>
                          <th class="border border-gray-300">Insolation</th>
                        </tr>

                        @foreach($budgets as $budget)
                        <tr>
                          <td class="border border-gray-300">{{ $curprj->name }}</td>
                          <td class="border border-gray-300">{{ $budget['year'] }}</td>
                          <td class="border border-gray-300">{{ $budget['month'] }}</td>
                          <td class="border border-gray-300">{{ $budget['budget'] }}</td>
                          <td class="border border-gray-300">{{ $budget['insolation'] }}</td>
                        </tr>
                        @endforeach

                    </table>

                </div>
            </div>
        </div>
    </div>

</x-layouts.app>
