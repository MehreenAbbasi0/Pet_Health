<?php

namespace App\Http\Controllers;



use App\Models\Health;

use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function index()
    {  
        return view('health.health_record_store');
    }

    public function store(Request $request)
    {
        $Store=new Health;
        $Store->pet_name=$request->pet_name;
        $Store->symptoms=$request->symptoms;
        $Store->diagnosis=$request->diagnosis;
        $Store->treatment=$request->treatment;
        $Store->save();
        return redirect()->back();
    }

   
    public function show()
    {
        $Show=Health::all();
        return view('health.health_record_display',compact('Show'));
    }

   
    public function edit(Request $request)
    {
        $id=$request->id;
        $Edit=Health::where('id',$id)->first();
        if($Edit){
            return view('health.health_record_update',compact('Edit'));
        }
        else{
            return redirect()->route('health_record_display');
        }
    }

   
    public function update(Request $request)
    {
        $id=$request->id;
        $Update=Health::where('id',$id)->first();
        if($Update)
        {
            $Update->pet_name=$request->pet_name;
            $Update->symptoms=$request->symptoms;
            $Update->diagnosis=$request->diagnosis;
            $Update->treatment=$request->treatment;      
            $Update->update();
            return redirect()->route('health_record_display');
        }
        else
        {
            return redirect()->route('health_record_display');
        }
    }

    public function delete(Request $request)
    {
        $id=$request->id;
        $delete=Health::where('id',$id)->first();
        if($delete)
       {
        $delete->delete();
        return redirect()->route('health_record_display');
        }
        else{
            return redirect()->route('health_record_display');
        }
    }
}
