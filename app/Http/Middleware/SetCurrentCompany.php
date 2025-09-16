<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentCompany
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->active_company_id) {
            $company = $user->companies()->find($user->active_company_id);
            if ($company) {
                $request->attributes->set('currentCompany', $company);
            }
        }
        return $next($request);
    }
}
