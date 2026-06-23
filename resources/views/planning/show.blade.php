<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Voertuig #{{ $vehicle->id }} Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <strong>Voertuig ID:</strong> {{ $vehicle->id }}
                        </div>
                        <div>
                            <strong>Type:</strong> {{ $vehicle->chassis->type }}
                        </div>
                        <div>
                            <strong>Build Time:</strong> {{ $vehicle->build_time }} uur
                        </div>
                        <div>
                            <strong>Created At:</strong> {{ $vehicle->created_at->format('d-m-Y H:i:s') }}
                        </div>

                        <div>
                            <strong>chassis: </strong> {{ $vehicle->chassis->name }} 
                            <x-image src="{{ $vehicle->chassis->imageURL }}" alt="image"/>
                        </div>
                        <div>
                            <strong>stuur: </strong> {{ $vehicle->steering->name }} 
                            <x-image src="{{ $vehicle->steering->imageURL }}" alt="image"/>
                        </div>
                        <div>
                            <strong>wielen: </strong> {{ $vehicle->wheels->name }} 
                            <x-image src="{{ $vehicle->wheels->imageURL }}" alt="image"/>
                        </div>
                        <div>
                            <strong>aandrijving: </strong> {{ $vehicle->drivetrain->name }} 
                            <x-image src="{{ $vehicle->drivetrain->imageURL }}" alt="image"/>
                        </div>

                        @if($vehicle->seats)
                            <div>
                                <strong>stoelen: </strong> {{ $vehicle->seats->name }} 
                                <x-image src="{{ $vehicle->seats->imageURL }}" alt="image"/>
                            </div>
                        @endif
                        <br>
                        <!-- daarna zorgen dat je status kan aanpassen -->
                        <div class="flex row">
                            @foreach(['In productie', 'Gereed voor levering', 'Geleverd'] as $status)
                                <form method="POST" action="{{ route('planning.updateStatus', $vehicle) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $status }}">
                                    <x-secondary-button type="submit">
                                        {{ $status }}
                                    </x-secondary-button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
