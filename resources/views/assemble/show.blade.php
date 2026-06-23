<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            @can('mechanic')
                Het voertuig is aangemaakt
            @endcan
            @can('customer')
                Hier is uw {{ $vehicle->chassis->type }} met het Id: {{ $vehicle->id }}
            @endcan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @can('customer')
                        <h2><strong>Status: {{ $vehicle->status }}</strong></h2>
                        <br>
                    @endcan
                    <p>
                        <strong>Chassis</strong><br>
                        <strong>naam:</strong> {{ $vehicle->chassis->name }} <br>
                        <strong>prijs: </strong> €{{ $vehicle->chassis->price }} <br>
                        <x-image src="{{ $vehicle->chassis->image_URL }}" alt="image"/>
                    </p>
                    <br>
                    <p>
                        <strong>Aandrijving</strong><br>
                        <strong>naam:</strong> {{ $vehicle->drivetrain->name }} <br>
                        <strong>prijs: </strong> €{{ $vehicle->drivetrain->price }} <br>
                        <x-image src="{{ $vehicle->drivetrain->image_URL }}" alt="image"/>
                    </p>
                    <br>
                    <p>
                        <strong>wielen</strong><br>
                        <strong>naam:</strong> {{ $vehicle->wheels->name }} <br>
                        <strong>prijs: </strong> €{{ $vehicle->wheels->price }} <br>
                        <x-image src="{{ $vehicle->wheels->image_URL }}" alt="image"/>
                    </p>
                    <br>
                    <p>
                        <strong>Stuur</strong><br>
                        <strong>naam:</strong> {{ $vehicle->steering->name }} <br>
                        <strong>prijs: </strong> €{{ $vehicle->steering->price }} <br>
                        <x-image src="{{ $vehicle->steering->image_URL }}" alt="image"/>
                    </p>
                    @if($vehicle->seats)
                        <br>
                        <p>
                            <strong>Stoelen</strong><br>
                            <strong>naam:</strong> {{ $vehicle->seats->name }} <br>
                            <strong>prijs: </strong> €{{ $vehicle->seats->price }} <br>
                            <x-image src="{{ $vehicle->seats->image_URL }}" alt="image"/>
                        </p>
                    @endif

                    @can('customer')
                        <br>
                        <p>Heeft u vragen over uw voertuig? Vraag het dan aan onze monteur of kom langs in de winkel.</p>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
