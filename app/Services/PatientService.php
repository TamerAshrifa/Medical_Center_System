<?php

namespace App\Services;

use App\DTOs\Patient\PatientDTO;
use App\DTOs\Patient\PatientDTOUpdate;
use App\Enums\UserRoleEnum;
use App\GeneralClasses\Response;
use App\Models\Patient;
use App\Models\User;
use App\Repositories\Interfaces\PatientRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Traits\AssignsUserRole;
use App\Traits\UpdatesOnlyWhenDirty;

class PatientService extends Service
{
    use AssignsUserRole, UpdatesOnlyWhenDirty;

    public function __construct(
        protected PatientRepositoryInterface $patientRepository,
        protected UserRepositoryInterface $userRepository,
    ) {
        parent::__construct();
    }

    public function paginate(): Response
    {
        $records = $this->patientRepository->paginate($this->perPage);
        return ok($this->paginationMessage($records), $records->items());
    }
    public function add(PatientDTO $dto): Response
    {
        $user = User::find($dto->user_id);

        $addedPatient = $this->assignRole($user, UserRoleEnum::PATIENT, fn() => Patient::create($dto->toArray()));

        return ok('Patient added successfully', $addedPatient, 201);
    }
    public function show(int $id): Response
    {
        return ok(null, Patient::with('user:id,first_name,last_name')->findOrFail($id));
    }
    public function update(PatientDTOUpdate $dto, int $id): Response
    {
        $patient = Patient::findOrFail($id);

        return $this->updateIfDirty($patient, $dto->toArray(), 'Patient');
    }
    public function delete(int $id): Response
    {
        $patient = Patient::with('user:id,first_name,last_name')->findOrFail($id);

        if ($patient->appointments()->upcomingPending()->exists())
            return fail(
                'Sorry, this patient can\'t be deleted while having upcoming pending appointments, please wait until they are completed or cancelled',
                409
            );

        $user = $patient->user;
        if ($user == null)
            return fail('User of patient not found', 404);

        try {
            if (!$this->patientRepository->delete($patient))
                throw new \LogicException('Failed to Delete patient, please try again');
        } catch (\LogicException $e) {
            return fail($e->getMessage(), 500);
        }

        return ok(null, null, 204);
    }
    public function search(string $searchWord): Response
    {
        return ok(null, $this->patientRepository->search($searchWord));
    }
}