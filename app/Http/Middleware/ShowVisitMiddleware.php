<?php

namespace App\Http\Middleware;

use App\Enums\UserRoleEnum;
use App\Models\Visit;
use App\Repositories\Interfaces\MedicalRecordAccessRepositoryInterface;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ShowVisitMiddleware
{
    public function __construct(
        protected MedicalRecordAccessRepositoryInterface $medicalRecordAccessRepository,
    ) {
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $user = Auth::user();

        if (!$user->role)
            return error_response('Unauthorized');

        if ($user->role == UserRoleEnum::ADMIN)
            return $next($request);

        if (
            $user->role == UserRoleEnum::PATIENT &&
            $user->patient->id != Visit::findOrFail($request->route('id'), ['appointment_id'])->appointment->patient_id
        )
            return error_response('Patients can\'t see other patients\' visits');

        if (
            $user->role == UserRoleEnum::DOCTOR &&
            !($this->medicalRecordAccessRepository->hasAccess($request->route('id'), $user->doctor->id))
        )
            return error_response('Sorry, You don\'t have access permission to this visit');

        return $next($request);
    }
}
