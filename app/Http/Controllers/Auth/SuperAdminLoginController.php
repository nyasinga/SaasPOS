<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Illuminate\Http\Request;
use App\Models\landlord\LandlordUser;
use Illuminate\Support\Facades\Auth;

class SuperAdminLoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard('landlord');
    }

    public function login()
    {
        if(isset($_COOKIE['language']))
            \App::setLocale($_COOKIE['language']);
        else
            \App::setLocale('en');
        //getting theme
        if(isset($_COOKIE['theme']))
            $theme = $_COOKIE['theme'];
        else
            $theme = 'light';
        
        try {
            $general_setting = \App\Models\GeneralSetting::latest()->first();
        } catch (\Exception $e) {
            $general_setting = null;
        }
        
        return view('landlord.login', compact('theme', 'general_setting'));
    }

    public function store(Request $request)
    {
        $input = $request->all();

        $this->validate($request, [
            'name' => 'required',
            'password' => 'required',
        ]);

        $fieldType = filter_var($request->name, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if($this->guard()->attempt(array($fieldType => $input['name'], 'password' => $input['password']))) {
            // Always redirect to superadmin dashboard when logging in via superadmin-login
            return redirect()->route('superadmin.dashboard');
        }
        else {
            return redirect()->back()->with('not_permitted', __('db.Invalid username or password'));
        }
    }

    public function logout(Request $request)
    {
        $this->guard()->logout();
        return redirect('/');
    }
}