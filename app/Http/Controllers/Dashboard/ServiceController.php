<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Section;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $doctors = Doctor::all();
        $sections = Section::all();
        $appointments = Appointment::all();
        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];


        return view(
            'dashboard.services.index',
            compact('sections', 'doctors', 'appointments', 'days')
        );
    }
    public function create(Request $request)
    {
        Section::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);
        return redirect()->route('services.index');
    }
    public function edit(Request $request)
    {

        $section = Section::findOrFail($request->id);
        $section->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);
        session()->flash('edit');
        return redirect()->route('services.index');

        // return $section;

    }
    public function delete(Request $request)
    {
        Section::destroy($request->id);
        return redirect()->route('services.index');

    }
    // test
 
}

