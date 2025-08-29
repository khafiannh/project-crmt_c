<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
// {
//     public function showForm()
//     {
//         return view('register');
//         // return "Welcome";
//     }

//     public function register(Request $request)
//     {
//         // Validasi & simpan data (sementara cukup dump dulu)
//         dd($request->all());
//     }
// }


{
    public function login(){
        return view('login');
    }

    public function signup(){
        return view('registration');
    }

    public function logincheck(Request $request){
            $credential = $request->validate([
                'email'=>'required|email',
                'password'=>'required',

            ]); 

            if(Auth::attempt($credential)){
                return redirect()->route('dashboard');
            }
//             else {
//             // Jika gagal login
//             return back()->withErrors([
//                 'email' => 'Email atau password salah',
//             ]);
// }

        
    }
    
    public function registercheck(Request $request){
            $validation = $request->validate([
                'name'=>'required',
                'email'=>'required|email',
                'password'=>'required',
                
            ]);
            $user = USER::Create($validation);
            Auth::login($user);

            return redirect()->route('login');
    }
  
    public function goDashboard(){
        if(Auth::check() && Auth::user()->usertype=='admin'){
            return view('admin.dashboard');
        }
        else if(Auth::check() && Auth::user()->usertype=='user'){
            return view('dashboard');
        }
        else {
            return redirect()->route('login');
        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
}