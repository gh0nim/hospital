<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;




class DoctorController extends Controller
{
    //
    public function index()
    {
        $doctors = Doctor::with(['section', 'image', 'appointments'])->get();
        return response($doctors);
    }

    public function create(Request $request)
    {


        Doctor::create([
            'name' => $request->doctor_name,
            'phone' => $request->doctor_phone,
            'section_id' => $request->doctor_section['id'],
            'email' => $request->doctor_email,
            'status' => $request->doctor_status['code'],
            'photo' => $request->doctor_image,
            'password' => Hash::make($request->doctor_password),
        ]);
        $doctor_id = Doctor::latest()->first()->id;

        for ($i = 0; $i < count($request->appointments); $i++) {
            $response[] = $request->appointments[$i]['name'];
        }
        Appointment::create([
            'name' => implode(' / ', $response),
            'doctor_id' => $doctor_id,
        ]);
        return response($response);
        // return response($request);


    }
    public function delete(Request $request)
    {
        Doctor::findOrFail($request->id);
        Doctor::destroy($request->id);
        return response($request->msg);
        // return 'kilo';

    }
    public function delete_checked(Request $request)
    {
        Doctor::destroy($request->ids);
        return response($request);

    }
    public function edit(Request $request)
    {
        Doctor::where('id', $request->id)
            ->update($request->all());
        return response($request);

    }









    // public function create(Request $request)
    // {


    //     // // DB::beginTransaction();
    //     // // try {
    //     Doctor::create([
    //         'name' => $request->doctor_name,
    //         'phone' => $request->doctor_phone,
    //         'section_id' => $request->doctor_section,
    //         'email' => $request->doctor_email,
    //         'status' => $request->doctor_status,
    //         'photo' => $request->doctor_photo,
    //         'password' => Hash::make($request->doctor_password),
    //     ]);

    //     if ($request->hasFile('photo')) // $imagename = photo ---> the name of input
    //     {
    //         // Check img
    //         $inputname = $request->photo;
    //         $name = $request->input('doctor_name'); // put the namefield in $name
    //         $file_name = $name . '.' . $inputname->getClientOriginalExtension();

    //         // insert Image
    //         $Image = new DoctorImage();
    //         $Image->file_name = $file_name;
    //         $Image->doctor_id = Doctor::latest()->first()->id;
    //         $Image->save();
    //         $request->file('photo')->storeAs('Doctors_images', $file_name, 'upload_image');
    //         // اسم الفولدر للى جوة الباث اللى جاى من الكونفيج,   image name,      driver name --> into config

    //     } else {
    //         $Image = new DoctorImage();
    //         $Image->file_name = 'pic-1.png';   //make default image for unuploaded image doctor
    //         $Image->doctor_id = Doctor::latest()->first()->id;
    //         $Image->save();

    //     }
    //     $doctor_id = Doctor::latest()->first()->id;
    //     Appointment::create([
    //         'name' => implode(' / ', $request->appointments),
    //         'doctor_id' => $doctor_id,
    //     ]);
    //     // return $request;
    //     return redirect()->route('doctors.index');
    //     // return response()->json(implode(' / ', $request->appointments) );

    //     // } catch (\Throwable $th) {
    //     //     DB::rollBack();
    //     //     return redirect()->back()->withErrors(['error' => $th->getMessage()]);

    // }



}
