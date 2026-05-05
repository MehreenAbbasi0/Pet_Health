<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    
    public function index()
    {
        return view('role.role_record_store');
    }

    public function store(Request $request)
    {
        $Store=new Role;
        $Store->role_name=$request->role_name;
        $Store->save();
        return redirect()->back();
    }

    public function show()
    {
        $Show=Role::all();
        return view('role.role_record_display',compact('Show'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $id=$request->id;
        $Edit=Role::where('id',$id)->first();
        if($Edit){
            return view('role.role_record_update',compact('Edit'));
        }
        else{
            return redirect()->route('role_record_display');
        }
    }

    
    public function update(Request $request)
    {
        $id=$request->id;
        $Update=Role::where('id',$id)->first();
        if($Update)
        {
            $Update->role_name=$request->role_name;
            $Update->update();
            return redirect()->route('role_record_display');
        }
        else
        {
            return redirect()->route('role_record_display');
        }
    }

    public function delete(Request $request)
    {
        $id=$request->id;
        $delete=Role::where('id',$id)->first();
        if($delete)
       {
        $delete->delete();
        return redirect()->route('role_record_display');
        }
        else{
            return redirect()->route('role_record_display');
        }
    }
}
