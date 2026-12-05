<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_authed')) {
            return redirect()->route('admin.orders');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $password = (string) $request->input('password', '');

        if ($password !== '' && hash_equals((string) env('ADMIN_PASSWORD', 'mino1234'), $password)) {
            $request->session()->put('admin_authed', true);

            return redirect()->route('admin.orders');
        }

        return back()->with('error', 'كلمة المرور غلط، حاول تاني');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_authed');

        return redirect()->route('admin.login');
    }
}
