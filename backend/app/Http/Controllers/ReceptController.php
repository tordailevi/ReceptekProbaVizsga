<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recept;

class ReceptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Recept::with('kategoria')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nev' => 'required|string|max:255',
            'kat_id' => 'required|exists:kategoriak,id',
            'kep_eleresi_ut' => 'nullable|string|max:255',
            'leiras' => 'required|string',
            'datum' => 'nullable|date',
        ]);

        // ha nincs dátum, akkor mostani dátum
        if (!isset($validated['datum'])) {
            $validated['datum'] = now();
        }

        $recept = Recept::create($validated);

        return response()->json($recept, 201); // 201 = létrehozva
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
    public function destroy($id)
    {
        $recept = Recept::find($id);

        if (!$recept) {
            return response()->json(['message' => 'Recept nem található'], 404);
        }

        $recept->delete();

        return response()->json(['message' => 'Recept sikeresen törölve']); 
    }
}
