<?php

namespace App\Http\Controllers;

use Flasher\Laravel\Facade\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Throwable;

class LoginController extends Controller
{
    public function index()
    {
        return view('Login_Page.login');
    }

    public function showRegistrationForm()
    {
        return view('Login_page.registration');
    }

    public function register(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:50|min:3',
                'email' => 'required|string|email|max:50',
                'password' => 'required|string|min:8',
            ]);

            if ($validator->fails()){
                flash()->error('Registration failed. Please try again.');
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            }

            $user = User::create($request->all());
            flash()->success('Registration Success.');
            return redirect()->route('login');
        }
        catch(Throwable $e){
            flash()->error('Failed to register User');
            return redirect()->back()->withInput($request->input());
        }
        
    }

    public function Login(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            if($validator->fails()){
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            }

            if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
                flash()->success('Login Success.');
                return redirect()->route('admin.dashboard');
            } else {
                flash()->error('Invalid credentials given.');
                return redirect()->back()->withInput($request->input());
            }
        }
        catch(Throwable $e){
            flash()->error($e->getMessage());
            return redirect()->back()->withInput($request->input());
        }
    }
}
