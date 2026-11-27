<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next){
        $user=User::find(session('id_user'));

        if(!$user || !$user->isAdmin())
            return redirect()->route('login.form')->withErrors(['email'=>'Halaman ini hanya dapat diakses oleh admin.']);

        return $next($request);
    }
}
