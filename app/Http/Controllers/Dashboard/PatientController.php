<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Section;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        $sections = Section::all();
        $patients = Patient::all();
        return view(
            'dashboard.patients.index',
            compact('patients', 'doctors', 'sections')
        );
    }
    public function create(Request $request)
    {
        Patient::create([

            'name' => $request->patient_name,
            'section_id' => $request->patient_section,
            'phone' => $request->patient_phone,
            'discription' => $request->patient_discription,
            'Gender' => $request->patient_gender,
            'Date_of_Birth' => $request->date_of_birth,
            'doctor_id'=>$request->doctor_responsable
        ]);
        return redirect()->route('patients.index');
        // return $request;
    }
    public function edit(Request $request)
    {

        $patient = Patient::findOrFail($request->id);
        $patient->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);
        session()->flash('edit');
        return redirect()->route('patients.index');

        // return $patient;

    }
    public function delete(Request $request)
    {
        Patient::destroy($request->id);
        return redirect()->route('patients.index');

    }

    public function show($patient_id){
        $patient_data = Patient::with('section')->findOrFail($patient_id);
        $patients = Patient::all();
        $sections = Section::all();
         $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
        return view('dashboard.patients.show', compact('days','sections','patients','patient_data'));
    }

}
