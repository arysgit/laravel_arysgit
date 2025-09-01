<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Hospital;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index() {
        $hospitals = Hospital::orderBy('name')->get();
        $patients  = Patient::with('hospital')->latest()->paginate(10);
        return view('patients.index', compact('patients','hospitals'));
    }

    public function create(){
        return view('patients.form', [
            'patient'=>new Patient, 'hospitals'=>Hospital::orderBy('name')->get()
        ]);
    }

    public function store(Request $r){
        $data = $r->validate([
            'hospital_id'=>'required|exists:hospitals,id',
            'name'=>'required', 'address'=>'required', 'phone'=>'nullable'
        ]);
        Patient::create($data);
        return redirect()->route('patients.index')->with('ok','Berhasil ditambah');
    }

    public function edit(Patient $patient){
        return view('patients.form', [
            'patient'=>$patient, 'hospitals'=>Hospital::orderBy('name')->get()
        ]);
    }


    public function update(Request $r, Patient $patient){
        $data = $r->validate([
            'hospital_id'=>'required|exists:hospitals,id',
            'name'=>'required','address'=>'required','phone'=>'nullable'
        ]);
        $patient->update($data);
        return redirect()->route('patients.index')->with('ok','Berhasil diubah');
    }



    public function destroy(Patient $patient){
        $patient->delete();
        return response()->json(['ok'=>true]);
    }

    // FILTER DROPDOWN (AJAX): kembalikan partial <tbody>
    public function filter(?Hospital $hospital = null){
        $q = Patient::with('hospital')->latest();
        if ($hospital) $q->where('hospital_id', $hospital->id);
        $patients = $q->get();
        return view('patients._rows', compact('patients'));
    }
    public function show(\App\Models\Patient $patient)
    {
        $patient->load('hospital');
        return view('patients.show', compact('patient'));
    }

}
