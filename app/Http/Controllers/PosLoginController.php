<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class PosLoginController extends Controller
{
    public function showLogin()
    {
        return view('pages.pos.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // first normal auth attempt
        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // ❌ check POS permission (inventory + group)
            if (
                ($user->inventory_id == 5 && $user->user_group_id == 2) ||
                $user->hasRole('super_admin') ||
                $user->can('manage pos')
            ) {
                return redirect()->route('posDashboard');
            }

            Auth::logout();

            return back()->with('error', 'You are not allowed to access POS system.');
        }

        return back()->with('error', 'Invalid login credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('pos.login');
    }
}
