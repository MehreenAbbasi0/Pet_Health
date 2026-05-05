<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Hash;
use Auth;

class AuthenticationController extends Controller
{
   
    public function ShowRegisterPage()
    {   $Role=Role::all();
        return view('auth.register',compact('Role'));
    }


    public function Register_User(Request $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role_id = $request->role;
        $user->save();

        return redirect()->route('login_page');
    }


    public function show()
    {
        $Show=User::all();
        return view('auth.register_record_display',compact('Show'));
        
    }


    public function edit(Request $request)
    {
        $id=$request->id;
        $Edit=User::where('id',$id)->first();
        if($Edit){
            $Role=Role::all();
            return view('auth.register_record_update',compact('Edit','Role'));
        }
        else{
            return redirect()->route('register_record_display');
        }
    }




    public function update(Request $request)
    {
        $id=$request->id;
        $Update=User::where('id',$id)->first();
        if($Update)
        {
            $Update->name = $request->name;
            $Update->email = $request->email;
            $Update->password = Hash::make($request->password);
            $Update->role_id = $request->role;
            $Update->update();
            return redirect()->route('register_record_display');
        }
        else
        {
            return redirect()->route('register_record_display');
        }
    }

    public function delete(Request $request)
    {
        $id=$request->id;
        $delete=User::where('id',$id)->first();
        if($delete)
       {
        $delete->delete();
        return redirect()->route('register_record_display');
        }
        else{
            return redirect()->route('register_record_display');
        }
    }




    public function ShowLoginPage()
    {
       
        return view('auth.login');
    }


    public function Login_User(Request $request)
    {
        $request->validate
        ([
            'email'=> 'required|string|max:255',
            'password'=> 'required',
        ]);

        $user = User::where('email', $request->email)->first();
        if($user)
        {
            $password=$user->password;
            if(Hash::check($request->password,$password))
            {
                if($user->role_id== '1')
                {
                    return redirect()->route('manager_dashboard');
                }
                elseif ($user->role_id == '3')
                {
                    return redirect()->route('owner_dashboard');
                }
                elseif ($user->role_id == '2') 
                {
                    return redirect()->route('vet_dashboard');
                }
                else
                {
                    return redirect()->back();
                }
            }
            else
            {
                return redirect()->back();
            }
        }


         // ......BUILT IN METHOD.....
         if(Auth::attempt($request->only('email','password')))
         {
             $request->session()->regenerate();
             $user=Auth::user();

             if($user->role_id=='1')
             {
                 return redirect()->route('manager_dashboard');
             }
             elseif ($user->role_id == '3')
             {
                 return redirect()->route('owner_dashboard');
             }
             elseif ($user->role_id == '2') 
             {
                 return redirect()->route('vet_dashboard');
             }
             else
             {
                 return redirect()->back();
             }
        }
        else
        {
             return redirect()->back();
        }
    }
         
     
    // public function logout()
    // {
    //     session()->forget('user');
    //     return redirect()->route('login_page');
    // }


    public function vet_dashboard()
    {
        return view('dashboard.vet');
    }

    public function owner_dashboard()
    {
        return view('dashboard.owner');
    }

    public function manager_dashboard()
    {
        return view('dashboard.manager');
    }



}