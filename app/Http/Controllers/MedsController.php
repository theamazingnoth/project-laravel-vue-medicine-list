<?php

namespace App\Http\Controllers;

use App\Models\Meds;
use Illuminate\Http\Request;

class MedsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // get all meds
        $meds = Meds::all();
        // return as json
        return response()->json($meds, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Display form to create a new med
        return view('meds.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'dosage' => 'nullable|string',
            'frequency' => 'nullable|string',
        ]);

        // create a new med
        $newMed = new Meds();
        $newMed->name = $validated['name'];
        $newMed->description = $validated['description'] ?? null;
        $newMed->dosage = $validated['dosage'] ?? null;
        $newMed->frequency = $validated['frequency'] ?? null;
        $newMed->save();
        //$med = Meds::create($validated);

        return redirect()->route('meds.index')->with('success', 'Medicine created successfully');

        // return the created med as json
        //return response()->json($newMed, 201)
    }

    /**
     * Display the specified resource.
     */
    public function show(Meds $medicine)
    {
        // return the specified med as json
        return response()->json($medicine);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meds $medicine)
    {
        // Display form to edit the specified med
        return view('meds.edit', compact('medicine'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meds $medicine)
    {
        // validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'dosage' => 'nullable|string',
            'frequency' => 'nullable|string',       
        ]);

        // update the specified med
        $medicine->update($validated);

        // return the updated med as json
        return response()->json($medicine);
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // find the specified med
        $medicine = Meds::find($id);

        if (!($medicine->id > 0)) {
            return response()->json(['message' => 'Medicine not found'], 404);
        }
        // delete the specified med
        $medicine->delete();

        // return a success response
        return response()->json(['message' => 'Medicine deleted successfully']);
    }
}
