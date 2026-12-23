<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $treatments = Treatment::all();

      return view('treatments.index', compact('treatments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('treatments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama_treatment' => 'required',
        'deskripsi' => 'nullable',
        'harga' => 'required|numeric',
        'durasi' => 'required|integer',
    ]);

    Treatment::create($request->all());

    return redirect()->route('treatments.index')
    ->with(['success' => 'Treatment berhasil ditambahkan.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $treatment = Treatment::findOrFail($id);

       return view('treatments.edit', compact('treatment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'nama_treatment' => 'required',
        'deskripsi' => 'nullable',
        'harga' => 'required|numeric',
        'durasi' => 'required|integer',
    ]);

    $treatment = Treatment::findOrFail($id);

    $treatment->update($request->all());

    return redirect()->route('treatments.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $treatment = Treatment::findOrFail($id);

    $treatment->delete();

    return redirect()->route('treatments.index')
  ->with(['success' => 'Data treatment berhasil dihapus.']);
    }
}
