<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        return view('owner.owner_record_store');
    }

    public function store(Request $request)
    {
        $Store=new Owner;
        $Store->name=$request->name;
        $Store->phone=$request->phone;
        $Store->address=$request->address;
        $Store->save();
        return redirect()->back();

    }

  
    public function show()
    {
        $Show=Owner::all();
        return view('owner.owner_record_display',compact('Show'));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $phone=$request->phone;
        $Edit=Owner::where('phone',$phone)->first();
        if($Edit){
            return view('owner.owner_record_update',compact('Edit'));
        }
        else{
            return redirect()->route('owner_record_display');
        }
    }

    public function update(Request $request)
    {
        $phone=$request->phonenumber;
        $Update=Owner::where('phone',$phone)->first();
        if($Update){
            $Update->name=$request->name;
            $Update->phone=$request->phone;
            $Update->address=$request->address;
            $Update->update();
            return redirect()->route('owner_record_display');
        }
        else{
            return redirect()->route('owner_record_display');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $phone=$request->phone;
        $delete=Owner::where('phone',$phone)->first();
        if($delete)
         {
          $delete->delete();
          return redirect()->route('owner_record_display');
          }
          else{
              return redirect()->route('owner_record_display');
          }
    }
}
