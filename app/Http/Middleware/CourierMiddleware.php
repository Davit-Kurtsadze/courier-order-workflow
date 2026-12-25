<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CourierMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // ადმინს ჩვეულებრივ ყველაფერზე აქვს წვდომა
        if (auth()->check() && (auth()->user()->role === 'courier' || auth()->user()->role === 'admin')) {
            return $next($request);
        }

        return redirect('/')->with('error', 'თქვენ არ გაქვთ კურიერის პანელზე წვდომის უფლება');
    }
}