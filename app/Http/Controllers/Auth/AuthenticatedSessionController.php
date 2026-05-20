<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Admin;
use App\Models\User;
use App\Notifications\verification;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {

        return view('auth.login');
    }
    public function user_generateOTP(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        $user->code = rand(1000, 9999);
        $user->expired_at = now()->addMinutes(10);
        $user->save();
    }
    public function admin_generateOTP(Request $request)
    {
        $admin = Admin::where('email', $request->email)->first();
        $admin->code = rand(1000, 9999);
        $admin->expired_at = now()->addMinutes(10);
        $admin->save();
    }


    public function verify_index(Request $request)
    {
        if (Admin::where('email', $request->email)->exists()) {
            $admin=Admin::where('email', $request->email)->first();
            $this->admin_generateOTP($request);
            
             $admin->notify(new verification());
            return view('auth.verify',  ['email' => $request->email]);
        }
        if ((User::where('email', $request->email)->exists())) {
            $user=User::where('email', $request->email)->first();
            $this->user_generateOTP($request);
            $user->notify(new verification());
            return view('auth.verify',  ['email' => $request->email]);
        }
    }

    public function verify_code(Request $request)
    {
        if (Admin::where('email', $request->email)
            ->where('code', $request->input('verify_code'))
            ->exists()
        ) {
            Auth::guard('admin')->loginUsingId(Admin::where('email', $request->email)->first()->id);
            return redirect()->route('doctors.index');
        }

        if (User::where('email', $request->email)
            ->where('code', $request->input('verify_code'))
            ->exists()
        ) {
            Auth::guard('web')->loginUsingId(User::where('email', $request->email)->first()->id);
            return redirect()->route('dashboard');
        }

        return 'error code ';
    }

    /**
     * Handle an incoming authentication request.
     */

    public function login(LoginRequest $request)
    {

        // for admins
        if (Admin::where('email', $request->input('email'))->exists()) {

            Admin::where('email', $request->input('email'))->update(['signed_at' => now()]);


            $request->admin_authenticate();

            $request->session()->regenerate();

            return redirect()->route('doctors.index');
        }

        // for users
        if (User::where('email', $request->input('email'))->exists()) {

            User::where('email', $request->input('email'))->update(['signed_at' => now()]);

            $request->user_generateOTP();

            $request->authenticate();

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }
    }


    public function user_resetOTP()
    {
        $user = User::where('email', Auth::user()->email)->update([
            'code' => null,
            'expired_at' => null
        ]);

        // dd($user->code);
    }
    public function admin_resetOTP()
    {
        $admin = Admin::where('email', Auth::user()->email)->update([
            'code' => null,
            'expired_at' => null
        ]);

        // dd($admin);
    }



    public function logout(Request $request)
    {
        // // dd($request);
        if (Auth::guard('web')) {

            $this->user_resetOTP();

            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/login');
        }
    }



    // admin login
    public function admin_signout(Request $request)
    {
        // dd($request);
        if (Auth::guard('admin')) {

            $this->admin_resetOTP();

            Auth::guard('admin')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/login');
            // return ('guard admin');
            // return $request;

        }
    }
}
