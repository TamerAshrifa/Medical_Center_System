<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use App\Repositories\Interfaces\PatientRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ShowPatientMiddleware
{
    public function __construct(
        protected PatientRepositoryInterface $PatientRepository,
    ) {
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $loggedUser = Auth::user();
        if (!$loggedUser->role)
            return error_response('Unauthorized');

        if ($loggedUser->role == UserRoleEnum::ADMIN)
            return $next($request);

        if ($loggedUser->role == UserRoleEnum::PATIENT && $loggedUser->patient->id != $request->route('id'))
            return error_response('Patients can\'t see other patients information', 403);

        return $next($request);
    }
}
