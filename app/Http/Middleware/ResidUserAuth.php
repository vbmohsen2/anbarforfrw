<?php

namespace App\Http\Middleware;

use App\Models\Receipt;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResidUserAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->check()) {
            if (auth()->user()->usertype_id != 4 && auth()->user()->usertype_id !=1) {
                abort(Response::HTTP_FORBIDDEN);
            }

        }
        else return redirect('/login');
        return $next($request);
    }
}
