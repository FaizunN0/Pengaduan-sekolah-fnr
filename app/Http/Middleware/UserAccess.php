<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserAccess
{
    public function handle(Request $request, Closure $next, $userType): Response
    {
        if(Auth::check()){
            if($userType == 'admin' && Auth::user()->is_admin == 1){
                return $next($request);
            }
            if($userType == 'siswa' && Auth::user()->is_admin == 0){
                return $next($request);
            }
        }
        return redirect('/');
    }
}
