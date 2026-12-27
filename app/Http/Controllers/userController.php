<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class userController extends Controller
{
    public function homeLogin(){
        return view("loginS/login");
    }
    public function login(Request $request){
        $listUser = User::where('phone', $request->phone)->first();
        if (isset($listUser->phone)) {
            
            if (Hash::check($request->password, $listUser->password)) {
                Auth::login($listUser);
                return redirect("/");
            }else{
                return redirect()->back()->with('error', 'کاربر گرامی رمز عبور اشتباه است🙏🤝🫶');
                return redirect("/user/login");
            }
        }else{
            return redirect()->back()->with('error', 'کاربر گرامی اول ثبت نام🙏🤝🫶');
        }
        
        
    }
    public function logout(Request $request){
        // dd($listUser);
        Auth::logout();
        return redirect("/");
    }
    public function register(Request $request){
        // dd($request->all());
        User::create($request->all());
        return redirect()->back()->with('maseage', 'کاربر گرامی با موفقیت ثبت نام شدی🙏🤝🫶');
        // User::create([
        //     "name" => $request->name,
        //     "family" => $request->email,
        //     "phone" => $request->password,
        //     "password" => $request->family,
        //     "email" => $request->phoneNumber,
        //     "birth_date" => $request->DateAndBirth
        // ]);
    }
}
