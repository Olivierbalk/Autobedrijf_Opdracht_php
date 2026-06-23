<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use App\Models\Vehicle;


//https://carbon.nesbot.com/docs/#api-week
//hier staat de documentatie van carbon


class PlanningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $nl = CarbonImmutable::now()->locale('nl'); //set dutch time
        $weeksInYear = range(1, $nl->weeksInYear()); //count how much weeks in year
        $timeBlocks = [8, 10, 12, 14]; // 4 timeslots per day

        $agenda = [];

        foreach ($weeksInYear as $week) { //for every week
            $startOfWeek = $nl->setISODate($nl->year, $week, 1);
            $agenda[$week] = ['week' => $week, 'days' => []];

            // looks which blocks are in use
            $occupiedBlocks = [];

            for ($i = 0; $i < 5; $i++) {
                $date = $startOfWeek->addDays($i); 
                $vehicles = Vehicle::whereDate('created_at', $date->toDateString())->get(); //get vehicles
                $blocks = array_fill_keys($timeBlocks, null); //sets each block to empty

                foreach ($vehicles as $vehicle) {
                    $remainingTime = $vehicle->build_time;
                    $currentDay = $i;
                    $currentHourIndex = 0;

                    while ($remainingTime > 0) {
                        $currentDate = $startOfWeek->addDays($currentDay); //get current day
                        
                        //check if timeblocks are made for the current day
                        if (!isset($occupiedBlocks[$currentDate->toDateString()])) {
                            $occupiedBlocks[$currentDate->toDateString()] = array_fill_keys($timeBlocks, null);
                        }


                        while ($currentHourIndex < count($timeBlocks) && $remainingTime > 0) {
                            $hour = $timeBlocks[$currentHourIndex];

                            if ($occupiedBlocks[$currentDate->toDateString()][$hour] === null) {
                                $occupiedBlocks[$currentDate->toDateString()][$hour] = $vehicle; //fills block with vehicle
                                $remainingTime -= 2;
                            }

                            $currentHourIndex++;
                        }

                        if ($remainingTime > 0) {
                            $currentDay++;
                            $currentHourIndex = 0;
                        }
                    }
                }

                // Zorg dat de dagen correct worden opgeslagen in de juiste week
                $agenda[$week]['days'][] = [
                    'date' => $date->isoFormat('dddd, D MMMM'),
                    'blocks' => $occupiedBlocks[$date->toDateString()] ?? $blocks
                ];
            }

            // **Verhoog de week hier pas als de hele week is verwerkt!**
            if (count($agenda[$week]['days']) >= 5) {
                $week++;
            }
        }

        // Zet de agenda om naar een collectie voor paginering
        $agendaCollection = collect($agenda);
        $currentPage = $request->get('page', $nl->week());

        $agendaPaginated = new LengthAwarePaginator(
            $agendaCollection->forPage($currentPage, 1),
            count($agendaCollection),
            1,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );

        return view('planning.index', ['agenda' => $agendaPaginated]);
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Haal het voertuig op via de ID
        $vehicle = Vehicle::findOrFail($id);

        // Geef het voertuig door aan de view
        return view('planning.show', ['vehicle' => $vehicle]);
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
    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'status' => 'required|in:In productie,Gereed voor levering,Geleverd',
        ]);
    
        $vehicle->update(['status' => $request->status]);

        return redirect()->route('planning.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
