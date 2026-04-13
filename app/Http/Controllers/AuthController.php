<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginProcess(Request $request)
    {
        $user = $request->only('email', 'password');

        if(Auth::attempt($user)) {
            if(Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk');
            } else {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil masuk');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal masuk');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Berhasil keluar');
    }
}
