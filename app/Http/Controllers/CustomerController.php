<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\User;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Haal de voertuigen op van de ingelogde gebruiker, waarbij customer_id gelijk is aan de ingelogde user-id
        $vehicles = Vehicle::all();

        // Retourneer de view met de voertuigen
        return view('customer.dashboard', ['vehicles' => $vehicles]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function show(string $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        return view('customer.show', ['vehicle' => $vehicle]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
