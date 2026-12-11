<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_user')) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/user/dashboard');
        }

        return $next($request);
    }
}
