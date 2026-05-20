<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class verify_code
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         $admin = Admin::where('email', $request->email)
            ->where('code', $request->input('verify_code'))
            ->where('expired_at', '>', now())
            ->firstOrFail();

        $user = User::where('email', $request->email)
            ->where('code', $request->input('verify_code'))
            ->where('expired_at', '>', now())
            ->firstOrFail();

        if (Auth::guard('admin')->check() || Auth::guard('web')->check()) {
            $request->validate([
                'verify_code' => 'required|integer',
            ]);
            if ($admin) {
                return redirect()->route('doctors.index');
            }
            if ($user) {
                return redirect()->route('dashboard');
            }
        }
return $next($request);
        // return redirect()->route('verify_index')
            // ->withErrors(['verify_code' => 'The provided verification code is incorrect or has expired.']);
    }
}
