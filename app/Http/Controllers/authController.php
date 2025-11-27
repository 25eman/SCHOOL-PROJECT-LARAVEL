<?php

namespace App\Http\Controllers;

 use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class authController extends Controller

{
    function registerpage (){
        return view("auth.register");
    }

    function loginpage (){
        return view("auth.login");
    }

    public function registeruser(Request $req){
        $data=$req->validate([
            'name' => 'required',
            'mail' => 'required|email|unique:users,mail',
            'password' => 'required',
        ]);

        $user=user::create($data);
        if($user){
            return redirect()->route('loginpage')->with('success','user Account created');
        }
        else{
            return "not inserted";
        }
    }

    public function loginuser(Request $req){
        $data = $req->validate([
              'mail' => 'required|email',
            'password' => 'required',
        ]);
        if(Auth::attempt($data)){
            return "User Login Successfully";
        }
        else{
            return back()->with('error', 'User mail and password is invalid');
        }
    }
}