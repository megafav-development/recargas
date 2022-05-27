<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeMerchant;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Support\Carbon;

class MerchantEmployeeController extends Controller {

    public function update(Merchant $merchant) {

        $deleteAllowedEmployees = [];
        $insertAllowedEmployees = [];
        $now = Carbon::now();

        $employees = User::whereIn('role', [User::ROLES['EMPLOYEE'], User::ROLES['MANAGER']])
            ->get();

        $allowed_employees = $merchant->employees;

        foreach($employees as $employee) {
            // If activated
            $employee_id = $employee->id;
            if ( request('employee_' . $employee_id . '_is_active') && !$allowed_employees->contains($employee_id) ) {
                $insertAllowedEmployees[] = [
                    'employee_id' => $employee_id,
                    'merchant_id' => $merchant->id,
                    'created_at' => $now,
                    'updated_at' => $now
                ];
            // If deactivated
            } elseif ( empty(request('employee_' . $employee_id . '_is_active')) && $allowed_employees->contains($employee_id) ) {
                $deleteAllowedEmployees[] = $employee_id;
            }
        }

        if (count($insertAllowedEmployees) > 0) {
            EmployeeMerchant::insert($insertAllowedEmployees);
        }

        if (count($deleteAllowedEmployees) > 0) {
            EmployeeMerchant::where('merchant_id', '=', $merchant->id)
                ->whereIn('employee_id', $deleteAllowedEmployees)
                ->delete();
        }

        return redirect()->route('admin.merchants.show', $merchant->id);
    }

}
