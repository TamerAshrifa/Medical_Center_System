<?php

namespace App\Http\Middleware;

use App\Models\MedicalRecordAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRoleEnum;
use App\Traits\ChecksOwnership;

class DestroyMedicalRecordAccessMiddleware
{
    use ChecksOwnership;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $this->denyIfNotOwner(
            UserRoleEnum::PATIENT,
            MedicalRecordAccess::where('id', $request->route('id'))->valueOrFail('patient_id'),
            'Patients can\'t revoke other patients\' given access permissions'
        ) ?? $next($request);
    }
}
