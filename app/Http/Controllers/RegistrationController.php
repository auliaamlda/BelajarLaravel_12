<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Patient;
use App\Models\Treatment;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $registrations = Registration::with(['patient', 'treatment'])->get();

    return view('registrations.index', compact('registrations'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $patients = Patient::all();
    $treatments = Treatment::all();

    return view('registrations.create', compact('patients', 'treatments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([    
        'patient_id' => 'required|exists:patients,id',
        'treatment_id' => 'required|exists:treatments,id',
        'tanggal_kunjungan' => 'required|date',
        'jam_kunjungan' => 'required',
        'keluhan' => 'nullable',
    ]);

    Registration::create($request->all());

    return redirect()->route('registrations.index')
       ->with(['success' => 'Pendaftaran berhasil disimpan.']);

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
        $registration = Registration::findOrFail($id);

    $patients = Patient::all();
    $treatments = Treatment::all();

    return view('registrations.edit', compact(
        'registration',
        'patients',
        'treatments'
    ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'treatment_id' => 'required|exists:treatments,id',
        'tanggal_kunjungan' => 'required|date',
        'jam_kunjungan' => 'required',
        'keluhan' => 'nullable',
        'status_pendaftaran' => 'required|in:Menunggu,Diterima,Selesai',
    ]);

    $registration = Registration::findOrFail($id);

    $registration->update($request->all());

    return redirect()->route('registrations.index')
    ->with(['success' => 'Data pendaftaran berhasil disimpan.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $registration = Registration::findOrFail($id);

    $registration->delete();

    return redirect()->route('registrations.index')
    ->with(['success' => 'Pendaftaran berhasil dihapus.']);
    }
}
