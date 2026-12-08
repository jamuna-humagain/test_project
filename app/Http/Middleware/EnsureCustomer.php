<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
     if($request->user() instanceof Customer){
        return response()->json([
            'success'=>false,
            'message'=>'Unauthorized. Customer access is required'
        ],403);
     }
        return $next($request);
    }
}
