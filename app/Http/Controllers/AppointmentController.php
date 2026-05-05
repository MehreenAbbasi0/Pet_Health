<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
  
    public function index()
    {
        return view('appointment.appointment_record_store');
    }

  
    public function store(Request $request)
    {
        $Store=new Appointment;
        $Store->owner_name=$request->owner_name;
        $Store->pet_name=$request->pet_name;
        $Store->time_slot=$request->time_slot;
        $Store->reason=$request->reason;
        $Store->save();
        return redirect()->back();
    }

    public function show()
    {
        $Show=Appointment::all();
        return view('appointment.appointment_record_display',compact('Show'));
    }

    public function show2()
    {
        $Show=Appointment::all();
        return view('appointment.appointment_record_display2',compact('Show'));
    }



    public function edit(Request $request)
    {
        $id=$request->id;
        $Edit=Appointment::where('id',$id)->first();
        if($Edit){
            return view('appointment.appointment_record_update',compact('Edit'));
        }
        else{
            return redirect()->route('appointment_record_display');
        }
    }

    public function update(Request $request)
    {
        $id=$request->id;
        $Update=Appointment::where('id',$id)->first();
        if($Update)
        {
            $Update->owner_name=$request->owner_name;
            $Update->pet_name=$request->pet_name;
            $Update->time_slot=$request->time_slot;
            $Update->reason=$request->reason;
            $Update->update();
            return redirect()->route('appointment_record_display');
        }
        else
        {
            return redirect()->route('appointment_record_display');
        }
    }

    public function delete(Request $request)
    {
        
        $id=$request->id;
        $delete=Appointment::where('id',$id)->first();
        if($delete)
       {
        $delete->delete();
        return redirect()->route('appointment_record_display');
        }
        else{
            return redirect()->route('appointment_record_display');
        }
    }
}
