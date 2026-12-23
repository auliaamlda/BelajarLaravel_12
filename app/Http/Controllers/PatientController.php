<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all();
    return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama_pasien' => 'required',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required',
        'no_telepon' => 'nullable',
        'email' => 'nullable|email',
        'alamat' => 'nullable',
    ]);

    Patient::create($request->all());

    return redirect()->route('patients.index')
    ->with(['success' => 'Data pasien berhasil disimpan.']);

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
         $patient = Patient::findOrFail($id);

         return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'nama_pasien' => 'required',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required',
        'no_telepon' => 'nullable',
        'email' => 'nullable|email',
        'alamat' => 'nullable',
    ]);

    $patient = Patient::findOrFail($id);

    $patient->update($request->all());

    return redirect()->route('patients.index')
    ->with(['success' => 'Data pasien berhasil diperbarui.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $patient = Patient::findOrFail($id);

         $patient->delete();

         return redirect()->route('patients.index')
         ->with(['success' => 'Data pasien berhasil dihapus.']);
    }
}
