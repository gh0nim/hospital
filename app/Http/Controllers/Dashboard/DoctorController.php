<?php
namespace App\Http\Controllers\Dashboard;

use App\Events\MyEvent;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorImage;
use App\Models\DoctorTranslation;
use Illuminate\Support\Facades\Storage;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class DoctorController extends Controller
{

 public function __construct()
    {
        // $this->middleware("auth");
    }
    public function index()
    {
        event(new MyEvent('hello from event'));

        $sections = Section::all();
        $doctors = Doctor::all();
        $appointments = Appointment::all();

        $days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
        return view('dashboard.doctors.index', compact('doctors', 'sections', 'appointments', 'days'));
    }

    public function edit(Request $request)
    {

        $doctor = Doctor::findOrFail($request->id);
        $doctor->update([
            'name' => $request->input('doctor_name'),
            'section_id' => $request->input('doctor_section'),
            'phone' => $request->input('doctor_phone'),
            'status' => $request->input('doctor_status'),
        ]);


        //  if update does not have photo it retrieves previous photo

        if ($request->hasFile('photo')) {
            $inputname = $request->photo;
            $name = $request->input('doctor_name'); // put the namefield in $name
            $file_name = $name . '.' . $inputname->getClientOriginalExtension();
            // insert Image
            DoctorImage::where('doctor_id', $request->id)
                ->update([

                    'file_name' => $file_name,
                    'doctor_id' => $request->id
                ]);
            Storage::disk('upload_image')->delete('Doctor_images/' . $request->doctor_name);
            $request->file('photo')->storeAs('Doctors_images', $file_name, 'upload_image');
        } else {

            $file_name = DB::table('doctor_images')
                ->where('doctor_id', $request->id)
                ->select('file_name');

            // insert Image
            DoctorImage::where('doctor_id', $request->id)
                ->update([
                    'file_name' => $file_name,
                    'doctor_id' => $request->id
                ]);
        }



        // عشان لو ما اختارش مغاد فى الابديت ياخد المعاد القديم

        $var = Appointment::firstWhere('doctor_id', $request->id);
        $appointment_id = DB::table('appointments')->where('doctor_id', $doctor->id)->first()->id; //to get value as string
        if ($request->input('appointments') == null) {

            Appointment::findOrFail($appointment_id)
                ->update([
                    'name' => implode(' / ', [$var->name]),  // old appointments for selected doctor
                ]);

        } else {
            Appointment::findOrFail($appointment_id)
                ->update([
                    'name' => implode(' / ', $request->input('appointments')),
                ]);
        }

        session()->flash('edit');
        return redirect()->route('doctors.index');


    }
    public function delete(Request $request)
    {

        Doctor::destroy($request->id);
        Storage::disk('upload_image')->delete('Doctors_images/' . $request->doctor_image); // delete image from director
        return redirect()->route('doctors.index');



    }





    // vue functions


    public function create(Request $request)
    {


        // // DB::beginTransaction();
        // // try {
        Doctor::create([
            'name' => $request->doctor_name,
            'phone' => $request->doctor_phone,
            'section_id' => $request->doctor_section,
            'email' => $request->doctor_email,
            'status' => $request->doctor_status,
            'photo' => $request->doctor_photo,
            'password' => Hash::make($request->doctor_password),
        ]);

        if ($request->hasFile('photo')) // $imagename = photo ---> the name of input
        {
            // Check img
            $inputname = $request->photo;
            $name = $request->input('doctor_name'); // put the namefield in $name
            $file_name = $name . '.' . $inputname->getClientOriginalExtension();

            // insert Image
            $Image = new DoctorImage();
            $Image->file_name = $file_name;
            $Image->doctor_id = Doctor::latest()->first()->id;
            $Image->save();
            $request->file('photo')->storeAs('Doctors_images', $file_name, 'upload_image');
            // اسم الفولدر للى جوة الباث اللى جاى من الكونفيج,   image name,      driver name --> into config

        } else {
            $Image = new DoctorImage();
            $Image->file_name = 'pic-1.png';   //make default image for unuploaded image doctor
            $Image->doctor_id = Doctor::latest()->first()->id;
            $Image->save();

        }
        $doctor_id = Doctor::latest()->first()->id;
        Appointment::create([
            'name' => implode(' / ', $request->appointments),
            'doctor_id' => $doctor_id,
        ]);
        // return $request;
        return redirect()->route('doctors.index');
        // return response()->json(implode(' / ', $request->appointments) );

        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     return redirect()->back()->withErrors(['error' => $th->getMessage()]);

    }
    public function delete_selected(Request $request)
    {

        DB::table('doctors')->delete();
        return redirect()->route('doctors.index');

    }
    public function test_index()
    {
        return view('vue.addform');
    }

    public function update($id)
    {

        return view(
            'vue.updateform',
            [
                'id' => $id,
                'doctor' => Doctor::findOrFail($id)
                // ->with('section')->get()
            ]
        );


    }
    public function ajaxFunc($section_id)
    {
        // DoctorTranslation::where('doctor_id', $section_id);
        return json_encode(Doctor::with('section')->where('section_id', $section_id)
            ->pluck('email'));

    }

}
















