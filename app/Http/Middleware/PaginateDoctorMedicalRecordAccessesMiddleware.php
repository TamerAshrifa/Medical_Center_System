<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PaginateDoctorMedicalRecordAccessesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user->role == UserRoleEnum::DOCTOR) {
            if ($request->route('doctor_id') != $user->doctor->id)
                return error_response('Doctors can\'t see other doctors\' access permissions');

            $request->route()->setParameter('with_unactive', false);
        }
        return $next($request);
    }
}
