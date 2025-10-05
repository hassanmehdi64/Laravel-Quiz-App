<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin; // Class names are usually capitalized
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'password' => 'required'
        ]);

        // -------------------------------------------

        $admin = Admin::where([
            'name' => $request->name,
            'password' => $request->password
        ])->first();

        if (!$admin) {
            $request->validate(
                [
                    'user' => 'required',
                ],
                ["user.required" => "User Does Not Exist"]
            );
        }

        Session::put('admin', $admin);
        return redirect('dashboard');
        // return view('welcome', ['name'=> $request->name]);
    }

    function dashboard()
    {
        $admin =  Session::get('admin');

        if ($admin) {

            return view('dashboard', ['name' => $admin->name]);
        } else {

            return redirect('dashboard');
        }
    }
}
