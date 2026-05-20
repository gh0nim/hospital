<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Section;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SectionController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        $sections = Section::all();
        $appointments = Appointment::all();
        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];


        return view(
            'dashboard.sections.index',
            compact('sections', 'doctors', 'appointments', 'days')
        );
    }
    public function create(Request $request)
    {
        Section::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return redirect()->route('sections.index');
    }
    public function edit(Request $request)
    {

        $section = Section::findOrFail($request->id);
        $section->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);
        session()->flash('edit');
        return redirect()->route('sections.index');

        // return $section;

    }
    public function delete(Request $request)
    {
        Section::destroy($request->id);
        return redirect()->route('sections.index');
    }
    public function show($section_id)
    {
        $section_data = Section::with('patients','doctors')->findOrFail($section_id);
        $sections = Section::all();
        $patients = Patient::all();
        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];

        return view('dashboard.sections.show', compact('section_data','section_id','sections',  'patients','days'));
    }
}
