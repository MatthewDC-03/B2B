<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CompleteRegistrationController extends Controller
{
    public function showCompletionForm(Request $request, $token)
    {
        return view('auth.complete-registration', ['token' => $token]);
    }

    public function complete(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'company_code' => ['required', 'string', 'regex:/^[A-Z]{3}$/', 'unique:companies,company_code'],
            'token' => ['required']
        ]);

        return DB::transaction(function () use ($request) {
            $user = User::where('uuid', $request->token)->firstOrFail();
            $company = Company::find($user->company_id);

            // Update company code
            $company->company_code = $request->company_code;
            $company->save();

            // Update user details
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->address = $request->address;
            $user->employee_code = $company->company_code . '00'; // First employee gets 00
            $user->is_activated = true;
            $user->save();

            return redirect()->route('login')
                ->with('status', 'Registration completed successfully! You can now login.');
        });
    }
}
