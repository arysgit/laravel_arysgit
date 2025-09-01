<?php
namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function index() {
        $hospitals = Hospital::latest()->paginate(10);
        return view('hospitals.index', compact('hospitals'));

    }


    public function create(){
        return view('hospitals.form', ['hospital'=>new Hospital]);
    }


    public function store(Request $r){
        $data = $r->validate([
            'name'=>'required','address'=>'required',
            'email'=>'nullable|email','phone'=>'nullable'
        ]);
        Hospital::create($data);
        return redirect()->route('hospitals.index')->with('ok','Berhasil ditambah');
    }

    public function edit(Hospital $hospital){

        return view('hospitals.form', compact('hospital'));
    }

    public function update(Request $r, Hospital $hospital){
        $data = $r->validate([
            'name'=>'required','address'=>'required',
            'email'=>'nullable|email','phone'=>'nullable'
        ]);
        $hospital->update($data);
        return redirect()->route('hospitals.index')->with('ok','Berhasil diubah');
    }
    public function destroy(Hospital $hospital){
        $hospital->delete();
        return response()->json(['ok'=>true]);
    }
    public function show(\App\Models\Hospital $hospital)
    {
        $hospital->loadCount('patients');
        // daftar pasien yang dimiliki RS ini, paginasi agar rapi
        $patients = $hospital->patients()->with('hospital')->latest()->paginate(10)->withQueryString();
        return view('hospitals.show', compact('hospital','patients'));
    }
}
