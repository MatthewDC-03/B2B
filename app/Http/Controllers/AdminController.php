<?php

namespace App\Http\Controllers;

use App\Mail\ApprovedMail;
use App\Models\User;
use App\Models\Admin;
use App\Services\AdminAuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\Log;
use App\Services\LoggerService;


class AdminController extends Controller
{
#region Core
    protected $adminAuthService;

    public function __construct(AdminAuthService $adminAuthService)
    {
        $this->adminAuthService = $adminAuthService;
    }
#endregion

#region Web-Routes
    public function adminpage()
    {
        $users = User::where('is_activated', true)->get();
        return view('dashboard.admin.userTable', compact('users'));
    }


    public function adminUserTable(){
        $users = User::where('is_activated', true)
                 ->orderBy('created_at', 'desc') // newest first
                 ->get();
        return view('dashboard.admin.userTable', compact('users'));
    }
#endregion

#region Admin-Login

  public function showLogs()
    {
    $logs = Log::with('user')->orderBy('created_at', 'desc')->paginate(50); // Adjust as needed
    return view('dashboard.admin.logs', compact('logs'));
    }

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'login-type' => 'required|in:administrator'  // Changed from 'role' to 'login-type'
    ]);


    if (Auth::guard('admin')->attempt([
        'email' => $request->email,
        'password' => $request->password
    ])) {
        $request->session()->regenerate();
        return redirect()->route('dashboard.admin.page');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->except('password'));
}
#endregion

#region Approve-User
    private function generateCompanyId($role){
        do{
            $roleCode = $role === 'supplier' ? '11' : '22';

            $industryCode = '11';

            $randomDigits = str_pad(rand(0,9999), 4, '0', STR_PAD_LEFT);

            $companyId = $roleCode . $industryCode . $randomDigits;

            $exists = User::where('company_id', $companyId)->exists();
        }while ($exists);

        return $companyId;
    }
    public function approveUser($id)
{
    $user = User::findOrFail($id);
    $companyId = $this->generateCompanyId($user->role);


    $user->is_approved  = true; // make sure your users table has 'approved' column
    $user->company_id = $companyId;

     LoggerService::log(
        'approve_user',
        'Approved user ID '.$user->id,
        Auth::id(),
        'admin',
        'web'
    );

    $user->save();

    Mail::to($user->email)->send(new ApprovedMail($user->email,$companyId));
    $user->save();

   return response()->json([
    'success' => true,
    'message' => 'User approved successfully.',
    'companyId' => $companyId // camelCase, matches JS
]);
}
#endregion

#region Disapprove-User
public function disapproveUser($id)
{
    $user = User::findOrFail($id);
    $user->is_approved  = false;
    $user->save();

    return back()->with('success', 'User disapproved successfully.');
}

public function logout(Request $request)
    {
        // Log out the user
        Auth::guard('admin')->logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the CSRF token
        $request->session()->regenerateToken();

        // Redirect to the login page
    return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
 #endregion
}
