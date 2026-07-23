<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $destinations = Destination::with('operator')->get();

        $arrangedDestinations = [];

        foreach ($destinations as $destination) {

            $slug = $destination->slug;

            $destinationColumns = $destination->toArray();

            unset($destinationColumns['slug']);

            $arrangedDestinations[$slug] = $destinationColumns;
        }

        return response()->json(['destinations' => $arrangedDestinations]);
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
    public function show(string $id)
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
