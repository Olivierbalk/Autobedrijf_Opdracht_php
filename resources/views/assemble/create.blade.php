<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Nieuw onderdeel toevoegen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-600 border border-red-300 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <!-- you cant use required in the form, because of the multiple options -->
                <form method="POST" action="/assemble/create" x-data="{ selectedType: '' }">
                    @csrf 
                    <label for="type">Onderdeel type:</label>
                    <select id="type" name="type" x-model="selectedType" class="block w-full mt-2 p-2 border rounded">
                        <option value="">Selecteer een type</option>
                        <option value="chassis">Chassis</option>
                        <option value="wheels">Wielen</option>
                        <option value="steering">Stuur</option>
                        <option value="seats">Stoelen</option>
                        <option value="drivetrain">Aandrijving</option>
                    </select>
                    <div class="mt-2">
                        <label for="part_name">Naam:</label>
                        <x-input id="part_name" type="text" name="eigenschappen[name]" required/>
                    </div>

                    <div x-show="selectedType === 'chassis'" class="mt-2">
                        <label for="chassis_wheels">Aantal wielen:</label>
                        <x-input id="chassis_wheels" type="number" name="eigenschappen[wheels]" />
                        <label for="chassis_type">Type:</label>
                        <x-input for="chassis_type" type="text" name="eigenschappen[type]" />
                        <label for="chassis_contents">Contents:</label>
                        <x-input for="chassis_contents" type="number" name="eigenschappen[contents]" />
                        <label for="chassis_width">Width:</label>
                        <x-input for="chassis_width" type="number" name="eigenschappen[width]" />
                        <label for="chassis_height">Height:</label>
                        <x-input for="chassis_height" type="number" name="eigenschappen[height]" />
                    </div>

                    <div x-show="selectedType === 'wheels'" class="mt-2">
                        <label for="wheel_type">Type of tire:</label>
                        <x-input id="wheel_type" type="text" name="eigenschappen[tire_type]" />
                        <label for="wheel_diameter">Diameter</label>
                        <x-input id="wheel_diameter" type="number" name="eigenschappen[diameter]" />
                        <label for="tire_amount">Amount:</label>
                        <x-input type="number" name="eigenschappen[amount]" />
                        <label for="suitable_for">Suitable for:</label>
                        <x-input id="suitable_for" type="text" name="eigenschappen[suitable_for]" />
                    </div>

                    <div x-show="selectedType === 'steering'" class="mt-2">
                        <label for="steering_shape">Shape</label>
                        <x-input type="text" name="eigenschappen[shape]" />
                        <label for="steering_special_adjustment">Speciale aanpassing:</label>
                        <x-input type="text" name="eigenschappen[special_adjustment]" />
                    </div>

                    <div x-show="selectedType === 'seats'" class="mt-2">
                        <label for="seats_amount">Aantal:</label>
                        <x-input type="number" name="eigenschappen[amount]" />
                        <label for="seats_material">materiaal:</label>
                        <x-input type="text" name="eigenschappen[material]" />
                    </div>

                    <div x-show="selectedType === 'drivetrain'" class="mt-2">
                        <label for="drivetrain_kind">Soort</label>
                        <x-input type="text" name="eigenschappen[kind]" />
                        <label for="drivetrain_power">Vermogen</label>
                        <x-input type="number" name=eigenschappen[power] />
                    </div>

                    <label for="chassis_time">Time:</label>
                    <x-input for="chassis_time" type="number" name="eigenschappen[time]" required/>
                        
                    <label for="chassis_price">price:</label>
                    <x-input for="chassis_price" type="number" name="eigenschappen[price]" required/>
                    
                    <label for="image_url" class="mt-2">Afbeelding URL:</label>
                    <x-input type="text" name="eigenschappen[image_URL]" required/>

                    <x-primary-button>Opslaan</x-primary-button>
                </form>                
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
