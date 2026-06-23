<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Home
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <p>
                        Beste klant. Welkom op onze website. Fijn dat u gebruik maakt van onze service.
                    </p>
                    <br>
                    <p><strong>Jouw voertuigen: (Klik op het voortuig voor meer informatie) </strong></p>
                    @foreach($vehicles as $vehicle)
                        <a href="{{ route('customer.show', ['vehicle' => $vehicle->id]) }}">
                            ID: {{ $vehicle->id }}, {{ $vehicle->chassis->type }}
                        </a>
                        <br>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
