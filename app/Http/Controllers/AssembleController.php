<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Chassis;
use App\Models\Seats;
use App\Models\Wheels;
use App\Models\Steering;
use App\Models\Drivetrain;
use App\Models\Vehicle;
use App\Models\Part;
use App\Models\User;

class AssembleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chassis = Chassis::all();
        $seats = Seats::all();
        $wheels = Wheels::all();
        $steering = Steering::all();
        $drivetrain = Drivetrain::all();

        return view('assemble.index', 
        ['chassis' => $chassis, 'seats' => $seats, 
         'wheels' => $wheels, 'steering' => $steering, 
         'drivetrain' => $drivetrain]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parts = Part::all();
        return view('assemble.create', ['parts' => $parts]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Valideer de invoer
        $validated = $request->validate([
            'chassis' => 'required',
            'wheels' => 'required',
            'steering' => 'required',
            'drivetrain' => 'required',
            'seats' => 'nullable',
            'customer_name' => 'required|string|max:255',
        ]);
    
        // Zoek de klant op basis van de naam
        $customer = User::where('name', $validated['customer_name'])->first(); // pak de eerste die je met die naam tegenkomt
    
        if (!$customer) {
            // Als de klant niet gevonden wordt, geef een foutmelding en behoud de oude invoer
            return redirect()->back()
            ->withInput($request->all())
            ->withErrors(['customer_name' => 'De opgegeven klant is niet gevonden.']);
        }
    
        // Zoek de onderdelen die zijn gekozen
        $chassis = Chassis::find($validated['chassis']);
        $wheels = Wheels::find($validated['wheels']);
        $steering = Steering::find($validated['steering']);
        $drivetrain = Drivetrain::find($validated['drivetrain']);
        
        // Bereken de build_time
        $build_time = ($chassis->time + $wheels->time + $steering->time + $drivetrain->time);
    
        // Creëer de data voor het voertuig
        $data = [
            'customer_id' => $customer->id, // Gebruik de klant-ID die we gevonden hebben
            'chassis_id' => $validated['chassis'],
            'wheels_id' => $validated['wheels'],
            'steering_id' => $validated['steering'],
            'drivetrain_id' => $validated['drivetrain'],
            'build_time' => $build_time,
            'status' => 'aangemaakt'
        ];
    
        // Voeg seats toe als deze zijn gekozen
        if ($request->has('seats')) {
            $data['seats_id'] = $request->input('seats');
            $seats = Seats::find($request->input('seats'));
            $build_time += $seats->time;
            $data['build_time'] = $build_time;  // Update build_time met seats tijd
        }
    
        // Maak het voertuig aan
        $vehicle = Vehicle::create($data);
    
        // Redirect naar de pagina van het gemaakte voertuig
        return redirect()->route('assemble.show', ['vehicle' => $vehicle->id]);
    }


    //store van nieuw onderdeel
    public function store_new(Request $request)
    {
        $type = $request->input('type');

        // Afhankelijk van het type vraag je verschillende data op
        switch ($type) {
            case 'chassis':
                $validatedData = $request->validate([
                    'eigenschappen.name' => 'required|string|max:255',
                    'eigenschappen.wheels' => 'required|integer|min:1|max:12',
                    'eigenschappen.type' => 'required|string|max:255',
                    'eigenschappen.contents' => 'required|integer|min:1|max:500000',
                    'eigenschappen.width' => 'required|integer|min:1|max:2.55',
                    'eigenschappen.height' => 'required|integer|min:1|max:4',
                    'eigenschappen.time' => 'required|integer|min:1',
                    'eigenschappen.price' => 'required|numeric|min:1',
                    'eigenschappen.image_URL' => 'required|string|url',
                ]);
                Chassis::create($validatedData['eigenschappen']);
                break;
    
            case 'wheels':
                $validatedData = $request->validate([
                    'eigenschappen.name' => 'required|string|max:255',
                    'eigenschappen.tire_type' => 'required|string|max:255',
                    'eigenschappen.diameter' => 'required|integer|min:1|max:28',
                    'eigenschappen.amount' => 'required|integer|min:1|max:12',
                    'eigenschappen.suitable_for' => 'required|string|max:255',
                    'eigenschappen.time' => 'required|integer|min:1',
                    'eigenschappen.price' => 'required|numeric|min:1',
                    'eigenschappen.image_URL' => 'required|string|url',
                ]);
                Wheel::create($validatedData['eigenschappen']);
                break;
    
            case 'steering':
                $validatedData = $request->validate([
                    'eigenschappen.name' => 'required|string|max:255',
                    'eigenschappen.shape' => 'required|string|max:255',
                    'eigenschappen.special_adjustment' => 'nullable|string|max:255',  
                    'eigenschappen.time' => 'required|integer|min:1',
                    'eigenschappen.price' => 'required|numeric|min:1',
                    'eigenschappen.image_URL' => 'required|string|url',
                ]);
                Steering::create($validatedData['eigenschappen']);
                break;
    
            case 'seats':
                $validatedData = $request->validate([
                    'eigenschappen.name' => 'required|string|max:255',
                    'eigenschappen.amount' => 'required|integer|min:1|max:80',
                    'eigenschappen.material' => 'required|string|max:255',
                    'eigenschappen.time' => 'required|integer|min:1',
                    'eigenschappen.price' => 'required|numeric|min:1',
                    'eigenschappen.image_URL' => 'required|string|url',
                ]);
                Seats::create($validatedData['eigenschappen']);
                break;
    
            case 'drivetrain':
                $validatedData = $request->validate([
                    'eigenschappen.name' => 'required|string|max:255',
                    'eigenschappen.kind' => 'required|string|max:255',
                    'eigenschappen.power' => 'required|numeric|min:1', 
                    'eigenschappen.time' => 'required|integer|min:1',
                    'eigenschappen.price' => 'required|numeric|min:1',
                    'eigenschappen.image_URL' => 'required|string|url',
                ]);
                Drivetrain::create($validatedData['eigenschappen']);
                break;
    
            default:
                return redirect()->back()->withErrors(['type' => 'Ongeldig onderdeel type.']);
        }
    
        return redirect()->route('assemble.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {   
        //laat het voertuig zien dat je in elkaar hebt gezet
        return view('assemble.show', ['vehicle' => $vehicle]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $type, string $id)
    {
        $models = [
            'chassis' => Chassis::class,
            'drivetrain' => Drivetrain::class,
            'wheels' => Wheels::class,
            'steering' => Steering::class,
            'seats' => Seats::class
        ];
        
        // als het type niet bestaat
        if (!array_key_exists($type, $models)) {
            return redirect('/assemble');
        }
    
        $model = $models[$type];
        $part = $model::find($id);
        
        //als de id niet gevonden wordt in de tabel
        if (!$part) {
            return redirect('/assemble');
        }
    
        return view('assemble.edit', compact('part', 'type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $type, $id)
    {
        // Zoek het juiste model en update de waarden
        switch ($type) {
            case 'chassis':
                $part = Chassis::find($id);
                $validationRules = [
                    'name' => 'required|string|max:255',
                    'type' => 'required|string|max:255',
                    'wheels' => 'required|integer|min:1|max:12',
                    'contents' => 'required|numeric|min:1|max:500000',
                    'width' => 'required|numeric|min:1|max:2.55',
                    'height' => 'required|numeric|min:1|max:4',
                    'time' => 'required|numeric|min:1',
                    'price' => 'required|numeric|min:1',
                    'image_URL' => 'required|url',
                ];
                break;
            
            case 'drivetrain':
                $part = Drivetrain::find($id);
                $validationRules = [
                    'name' => 'required|string|max:255',
                    'kind' => 'required|string|max:255',
                    'power' => 'required|numeric|min:1',
                    'time' => 'required|numeric|min:1',
                    'price' => 'required|numeric|min:1',
                    'image_URL' => 'required|url',
                ];
                break;
            
            case 'wheels':
                $part = Wheels::find($id);
                $validationRules = [
                    'name' => 'required|string|max:255',
                    'type_of_tire' => 'required|string|max:255',
                    'diameter' => 'required|numeric|min:1|max:28',
                    'amount' => 'required|integer|min:2|max:12',
                    'suitable_for' => 'required|string|max:255',
                    'time' => 'required|numeric|min:1',
                    'price' => 'required|numeric|min:1',
                    'image_URL' => 'required|url',
                ];
                break;
            
            case 'steering':
                $part = Steering::find($id);
                $validationRules = [
                    'name' => 'required|string|max:255',
                    'shape' => 'required|string|max:255',
                    'special_adjustment' => 'nullable|string|max:255',
                    'time' => 'required|numeric|min:1',
                    'price' => 'required|numeric|min:1',
                    'image_URL' => 'required|url',
                ];
                break;
            
            case 'seats':
                $part = Seats::find($id);
                $validationRules = [
                    'name' => 'required|string|max:255',
                    'amount' => 'required|integer|min:1|max:80',
                    'material' => 'required|string|max:255',
                    'time' => 'required|numeric|min:1',
                    'price' => 'required|numeric|min:1',
                    'image_URL' => 'required|url',
                ];
                break;
        }

        if (!$part) {
            return redirect('/assemble');
        }
    
        // Valideer de inkomende data
        $validatedData = $request->validate($validationRules);
    
        // Update het onderdeel met de gevalideerde data
        $part->update($validatedData);
    
        return redirect('/assemble');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($type, $id)
    {
        // Gebruik een switch statement om het juiste model te bepalen op basis van $type
        switch ($type) {
            case 'chassis':
                $part = Chassis::findOrFail($id);
                break;

            case 'drivetrain':
                $part = Drivetrain::findOrFail($id);
                break;

            case 'wheels':
                $part = Wheels::findOrFail($id);
                break;

            case 'steering':
                $part = Steering::findOrFail($id);
                break;

            case 'seats':
                $part = Seats::findOrFail($id);
                break;
        }

        $part->softDelete(); // Soft delete het onderdeel

        return redirect()->route('assemble.index');
    }
}
