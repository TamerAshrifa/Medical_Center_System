<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StorePatientMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $loggedUser = Auth::user();
        if (!($loggedUser->role == null || $loggedUser->role == UserRoleEnum::ADMIN)) {
            return error_response('Only admins and patients (to themselves) allowed');
        }

        if ($loggedUser->role == null && $loggedUser->id != $request->user_id) {
            return error_response('Patients can only add themselves');
        }

        return $next($request);
    }
}
