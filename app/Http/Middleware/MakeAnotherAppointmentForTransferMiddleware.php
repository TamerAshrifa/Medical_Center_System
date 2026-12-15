<?php

namespace App\Http\Middleware;

use App\Models\Transfer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRoleEnum;
use App\Traits\ChecksOwnership;

class MakeAnotherAppointmentForTransferMiddleware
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
            Transfer::where('id', $request->route('transfer_id'))->valueOrFail('patient_id'),
            'Patients can\'t make appointments for other patients\' transfers'
        ) ?? $next($request);
    }
}
