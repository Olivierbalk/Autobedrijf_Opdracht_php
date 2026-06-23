<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Bewerk {{ ($type) }}
                </h2>
            </div>
            <div>
                <x-primary-button form="delete-form">verwijderen</x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('assemble.update', ['type' => $type, 'id' => $part->id]) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="type" value="{{ $type }}">

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="name">
                                Naam
                            </label>
                            <x-input type="text" name="name" id="name" value="{{ old('name', $part->name) }}" required/>
                            @error('name')
                                <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        @if($type === 'chassis')
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="type">
                                    Type
                                </label>
                                <x-input type="text" name="type" id="type" value="{{ old('type', $part->type) }}" required/>
                                @error('type')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="wheels">
                                    Aantal wielen
                                </label>
                                <x-input type="number" name="wheels" id="wheels" value="{{ old('wheels', $part->wheels) }}" required/>
                                @error('wheels')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="contents">
                                    Inhoud
                                </label>
                                <x-input type="number" name="contents" id="contents" value="{{ old('contents', $part->contents) }}" required/>
                                @error('contents')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="width">
                                    Breedte
                                </label>
                                <x-input type="number" name="width" id="width" value="{{ old('width', $part->width) }}" required/>
                                @error('width')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="height">
                                    Hoogte
                                </label>
                                <x-input type="number" name="height" id="height" value="{{ old('height', $part->height) }}" required/>
                                @error('height')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                        @elseif($type === 'drivetrain')
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="kind">
                                    Soort
                                </label>
                                <x-input type="text" name="kind" id="kind" value="{{ old('kind', $part->kind) }}" required/>
                                @error('kind')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="power">
                                    Vermogen
                                </label>
                                <x-input type="text" name="power" id="power" value="{{ old('power', $part->power) }}" required/>
                                @error('power')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                        @elseif($type === 'wheels')
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="type_of_tire">
                                    Soort banden
                                </label>
                                <x-input type="text" name="type_of_tire" id="type_of_tire" value="{{ old('type_of_tire', $part->type_of_tire) }}" required/>
                                @error('type_of_tire')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="diameter">
                                    Diameter
                                </label>
                                <x-input type="number" name="diameter" id="diameter" value="{{ old('diameter', $part->diameter) }}" required/>
                                @error('diameter')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="amount">
                                    Aantal
                                </label>
                                <x-input type="number" name="amount" id="amount" value="{{ old('amount', $part->amount) }}" required/>
                                @error('amount')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="suitable_for">
                                    Geschikt voor
                                </label>
                                <x-input type="text" name="suitable_for" id="suitable_for" value="{{ old('suitable_for', $part->suitable_for) }}" required/>
                                @error('suitable_for')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>

                        @elseif($type === 'steering')
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="shape">
                                    Vorm
                                </label>
                                <x-input type="text" name="shape" id="shape" value="{{ old('shape', $part->shape) }}" required/>
                                @error('shape')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="special_adjustment">
                                    Speciale aanpassing
                                </label>
                                <x-input type="text" name="special_adjustment" id="special_adjustment" value="{{ old('special_adjustment', $part->special_adjustment) }}"/>
                            </div>

                        @elseif($type === 'seats')
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="amount">
                                    Aantal
                                </label>
                                <x-input type="number" name="amount" id="amount" value="{{ old('amount', $part->amount) }}" required/>
                                @error('amount')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="material">
                                    materiaal
                                </label>
                                <x-input type="text" name="material" id="material" value="{{ old('material', $part->material) }}" required/>
                                @error('material')
                                    <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="time">
                                Tijd
                            </label>
                            <x-input type="number" step="0.01" name="time" id="time" value="{{ old('time', $part->time) }}" required/>
                            @error('time')
                                <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="price">
                                Prijs (€)
                            </label>
                            <x-input type="number" step="0.01" name="price" id="price" value="{{ old('price', $part->price) }}" required/>
                            @error('price')
                                <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300" for="image_URL">
                                Afbeelding URL
                            </label>
                            <x-input type="text" name="image_URL" id="image_URL" value="{{ old('image_URL', $part->image_URL) }}" required/>
                            @error('image_URL')
                                <p class="text-xs text-red-500 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-primary-button>Opslaan</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" action="{{ route('assemble.update', ['type' => $type, 'id' => $part->id]) }}" id="delete-form" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</x-app-layout>
