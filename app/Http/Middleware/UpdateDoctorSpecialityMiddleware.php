<?php

namespace App\Http\Middleware;

use App\Repositories\Interfaces\DoctorSpecialityRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UpdateDoctorSpecialityMiddleware
{
    public function __construct(
        protected DoctorSpecialityRepositoryInterface $doctorSpecialityRepository,
    ) {
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return (Auth::user()->doctor->id != $this->doctorSpecialityRepository->find($request->route('id'))->doctor_id)
            ? error_response('Doctors can only edit their own specialities')
            : $next($request);
    }
}
