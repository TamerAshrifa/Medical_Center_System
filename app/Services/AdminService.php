<?php

namespace App\Services;

use App\Enums\UserRoleEnum;
use App\GeneralClasses\Response;
use App\Jobs\MonthlyReportJob;
use App\Models\Admin;
use App\Models\MonthlyReport;
use App\Models\User;
use App\Repositories\Interfaces\AdminRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Traits\AssignsUserRole;

class AdminService extends Service
{
    use AssignsUserRole;

    public function __construct(
        protected AdminRepositoryInterface $adminRepository,
        protected UserRepositoryInterface $userRepository,
    ) {
        parent::__construct();
    }
    public function search(string $searchWord): Response
    {
        return ok(null, $this->adminRepository->search($searchWord));
    }

    public function add(int $added_by_admin_id, int $user_id): Response
    {
        $user = User::findOrFail($user_id);
        if ($response = $this->failIfUserHasRole($user))
            return $response;

        $addedAdmin = $this->assignRole(
            $user,
            UserRoleEnum::ADMIN,
            fn() => Admin::create([
                'user_id' => $user_id,
                'added_by_admin_id' => $added_by_admin_id,
            ])
        );

        return ok('Admin added successfully', $addedAdmin, 201);
    }

    public function unactive(int $id): Response
    {
        $wasUnactivated = Admin::where('id', $id)->update(['is_active' => false]) > 0;
        return !$wasUnactivated
            ? fail('Admin wasn\'t unactivated, please try again', 500)
            : ok('Admin was unactivated successfully');
    }

    public function activate(int $id): Response
    {
        $wasActivated = Admin::where('id', $id)->update(['is_active' => true]) > 0;
        return !$wasActivated
            ? fail('Admin wasn\'t activated successfully, please try again', 500)
            : ok('Admin was activated successfully');
    }

    public function createMonthlyReport(string $dateOfMonth, int $idOfRequesterAdmin): Response
    {
        MonthlyReportJob::dispatch($dateOfMonth, $idOfRequesterAdmin);

        return ok('Monthly report is being generated, you will be notified when it is ready');
    }
    public function paginateMonthlyReports()
    {
        $records = MonthlyReport::query()
            ->with(with_user('madeByAdmin'))
            ->orderByDesc('created_at')
            ->paginate($this->perPage);

        return ok($this->paginationMessage($records), $records->items());
    }

}