<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Planning
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @foreach ($agenda as $week => $details)
                        <h3 class="text-lg font-bold">Week {{ $week }}</h3>
                        <table class="table-auto w-full border-collapse mt-4">
                            <thead>
                                <tr>
                                    <th class="border px-4 py-2">Dag</th>
                                    @foreach ([8, 10, 12, 14] as $hour)
                                        <th class="border px-4 py-2">{{ $hour }} - {{ $hour+2 }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($details['days'] as $day)
                                    <tr>
                                        <td class="border px-4 py-2 font-semibold">{{ $day['date'] }}</td>
                                        @foreach ($day['blocks'] as $hour => $vehicle)
                                            <td class="border px-4 py-2 text-center">
                                                @if ($vehicle)
                                                    <a href="{{ route('planning.show', $vehicle->id) }}">
                                                        <div class="bg-green-500 p-2 rounded">
                                                            Voertuig #{{ $vehicle->id }}, {{ $vehicle->chassis->type }}
                                                            <br>
                                                            {{ $vehicle->build_time }} uur
                                                        </div>
                                                    </a>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endforeach
                    <div class="mt-4">
                        {{ $agenda->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
