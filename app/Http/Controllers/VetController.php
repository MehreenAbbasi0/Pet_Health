<?php

namespace App\Http\Controllers;

use App\Models\Vet;
use Illuminate\Http\Request;

class VetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('vet.vet_record_store');
    }

    public function store(Request $request)
    {
        $Store=new Vet;
        $Store->name=$request->name;
        $Store->email=$request->email;
        $Store->specialization=$request->specialization;
        $Store->phone=$request->phone;
        $Store->save();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $Show=Vet::all();
        return view('vet.vet_record_display',compact('Show'));
    }

   
    public function edit(Request $request)
    {
        $id=$request->id;
        $Edit=Vet::where('id',$id)->first();
        if($Edit){
            return view('vet.vet_record_update',compact('Edit'));
        }
        else{
            return redirect()->route('vet_record_display');
        }
    }

   
    public function update(Request $request)
    {
        $id=$request->id;
        $Update=Vet::where('id',$id)->first();
        if($Update)
        {
            $Update->name=$request->name;
            $Update->phone=$request->phone;
            $Update->email=$request->email;
            $Update->specialization=$request->specialization;
            $Update->update();
            return redirect()->route('vet_record_display');
        }
        else
        {
            return redirect()->route('vet_record_display');
        }
    }

    public function delete(Request $request)
    {
        $id=$request->id;
        $delete=Vet::where('id',$id)->first();
        if($delete)
       {
        $delete->delete();
        return redirect()->route('vet_record_display');
        }
        else{
            return redirect()->route('vet_record_display');
        }
    }
}
