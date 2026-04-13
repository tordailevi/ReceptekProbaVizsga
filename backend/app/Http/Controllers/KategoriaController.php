<?php

namespace App\Http\Controllers;

use App\Models\Kategoria;
use Illuminate\Http\Request;

class KategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Kategoria::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nev' => 'required|string|max:255',
        ]);

        $kategoria = Kategoria::create($validated);

        return response()->json($kategoria, 201); // 201 = létrehozva
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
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
        $kategoria = Kategoria::find($id);

        if (!$kategoria) {
            return response()->json(['message' => 'Kategória nem található'], 404);
        }

        $kategoria->delete();

        return response()->json(['message' => 'Kategória sikeresen törölve']);
    }
}
