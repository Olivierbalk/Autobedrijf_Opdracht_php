<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Samenstellen
                </h2>
            </div>
            @can('buyer')
                <div>
                    <x-secondary-button>
                        <a href="/assemble/create">Toevoegen</a>
                    </x-secondary-button>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="/assemble">
                        @csrf
                        <div class="space-y-12">
                            <p class="font-semibold">Klantnaam</p>
                            <div class="border-b border-gray-900/10 pb-12">
                                <input type="text" name="customer_name" class="border-gray-300" value="{{ old('customer_name') }}" required>
                                @error('customer_name')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <p class="font-semibold">Chassis</p>
                            <div class="border-b border-gray-900/10 pb-12">
                                @foreach($chassis as $chassis)
                                    <div class="flex items-center space-x-4">
                                        <input 
                                            id="{{ $chassis->id }}" 
                                            type="radio" 
                                            name="chassis" 
                                            value="{{ $chassis->id }}" 
                                            required 
                                            {{ old('chassis') == $chassis->id ? 'checked' : '' }}  <!-- Voegt de oude waarde toe -->
                                        <label for="{{ $chassis->id }}">
                                            <a href="{{ route('assemble.edit', ['type' => 'chassis', 'id' => $chassis->id]) }}" class="text-blue-500">
                                                {{ $chassis->name }}: {{ $chassis->wheels }} wielen, 
                                                type: {{ $chassis->type }}, afmetingen: (I){{ $chassis->contents }}, 
                                                (B){{ $chassis->width }}, (H){{ $chassis->height }}, prijs: €{{ $chassis->price }}
                                            </a>
                                        </label>
                                    </div>
                                @endforeach
                                @error('chassis')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <p class="font-semibold">Aandrijving</p>
                            <div class="border-b border-gray-900/10 pb-12">
                                @foreach($drivetrain as $drivetrain)
                                    <input 
                                        id="{{ $drivetrain->id }}" 
                                        type="radio" 
                                        name="drivetrain" 
                                        value="{{ $drivetrain->id }}" 
                                        required 
                                        {{ old('drivetrain') == $drivetrain->id ? 'checked' : '' }}  <!-- Voegt de oude waarde toe -->
                                    <label for="{{ $drivetrain->id }}">
                                        <a href="{{ route('assemble.edit', ['type' => 'drivetrain', 'id' => $drivetrain->id]) }}" class="text-blue-500">
                                            {{ $drivetrain->name }}: {{ $drivetrain->kind }}, {{ $drivetrain->power }} pk, 
                                            prijs: €{{ $drivetrain->price }}
                                        </a>
                                    </label><br>
                                @endforeach
                                @error('drivetrain')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                            <p class="font-semibold">Wielen</p>
                            <div class="border-b border-gray-900/10 pb-12">
                                @foreach($wheels as $wheels)
                                    <input 
                                        id="{{ $wheels->id }}" 
                                        type="radio" 
                                        name="wheels" 
                                        value="{{ $wheels->id }}" 
                                        required 
                                        {{ old('wheels') == $wheels->id ? 'checked' : '' }}  <!-- Voegt de oude waarde toe -->
                                    <label for="{{ $wheels->id }}">
                                        <a href="{{ route('assemble.edit', ['type' => 'wheels', 'id' => $wheels->id]) }}" class="text-blue-500">
                                            {{ $wheels->name }}: {{ $wheels->amount }}, {{ $wheels->diameter }} inch, 
                                            soort banden: {{ $wheels->type_of_tire }}, geschikt voor: {{ $wheels->suitable_for }},
                                            prijs: €{{ $wheels->price }}
                                        </a>
                                    </label><br>
                                @endforeach
                                @error('wheels')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>       

                            <p class="font-semibold">Stuur</p>
                            <div class="border-b border-gray-900/10 pb-12">
                                @foreach($steering as $steering)
                                    <input 
                                        id="{{ $steering->id }}" 
                                        type="radio" 
                                        name="steering" 
                                        value="{{ $steering->id }}" 
                                        required 
                                        {{ old('steering') == $steering->id ? 'checked' : '' }}  <!-- Voegt de oude waarde toe -->
                                    <label for="{{ $steering->id }}">
                                        <a href="{{ route('assemble.edit', ['type' => 'steering', 'id' => $steering->id]) }}" class="text-blue-500">
                                            {{ $steering->name }}: {{ $steering->shape }}, 
                                            @if($steering->special_adjustment)
                                                speciaal: {{$steering->special_adjustment}},
                                            @endif
                                            prijs: €{{ $steering->price }}
                                        </a>
                                    </label><br>
                                @endforeach
                                @error('steering')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>                     

                            <p class="font-semibold">Stoelen</p>
                            <div class="border-b border-gray-900/10 pb-12">
                                @foreach($seats as $seat)
                                    <input 
                                        id="seat_{{ $seat->id }}" 
                                        type="radio" 
                                        name="seats" 
                                        value="{{ $seat->id }}" 
                                        {{ old('seats') == $seat->id ? 'checked' : '' }}  <!-- Voegt de oude waarde toe -->
                                    <label for="seat_{{ $seat->id }}">
                                        <a href="/assemble/edit/seats/{{ $seat->id }}" class="text-blue-500">
                                            {{ $seat->name }}: {{ $seat->amount }}, {{ $seat->material }},
                                            prijs: €{{ $seat->price }}
                                        </a>
                                    </label><br>
                                @endforeach
                            </div>

                            @can('mechanic')
                                <x-primary-button>Submit</x-primary-button>
                            @endcan
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
