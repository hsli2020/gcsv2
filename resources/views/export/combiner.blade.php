<x-layouts.app title="Combiner Data Exporting">

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12 text-gray-900">

                    <div class="mb-4 w-[40em] mx-auto">
                        <form method="GET">
                            <div class="mb-3">
                                <label class="inline-block w-[10em]"><b>Project</b></label>
                                <select class="select border" name="project">
                                    <option value="0" selected>Select Project</option>
                                    @foreach ($projects as $project)
                                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="inline-block w-[10em]"><b>Start Date</b></label>
                                <input class="input border" name="start-time" required type="date">
                            </div>

                            <div class="mb-3">
                                <label class="inline-block w-[10em]"><b>End Date</b></label>
                                <input class="input border" name="end-time" required type="date">
                            </div>

                            <div class="mb-3">
                                <label class="inline-block w-[10em]"></label>
                                <button type="submit" class="btn btn-info w-3/4">Export/Download</button>
                            </div>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>

</x-layouts.app>
