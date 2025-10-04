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


class AdminController extends Controller
{
#region Core
    protected $adminAuthService;

    public function __construct(AdminAuthService $adminAuthService)
    {
        $this->adminAuthService = $adminAuthService;
    }
#endregion

    /**
     * AJAX: verify current admin password
     */
    public function checkCurrentPassword(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return response()->json(['valid' => false], 401);
        }
        $request->validate([
            'current_password' => ['required','string']
        ]);
        $admin = Auth::guard('admin')->user();
        $ok = Hash::check($request->input('current_password'), $admin->password);
        return response()->json(['valid' => $ok]);
    }

    /**
     * Admin Settings landing page (Account & Security)
     */
    public function settingsPage()
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }
        return view('dashboard.admin.settings');
    }

    /**
     * Show Admin Change Password form
     */
    public function changePasswordForm()
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }
        return view('dashboard.admin.settings_change_password');
    }

    /**
     * Update Admin password
     */
    public function changePassword(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }

        $request->validate([
            'current_password' => ['required'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/', // at least one uppercase
                'regex:/[a-z]/', // at least one lowercase
            ],
        ], [
            'password.min' => 'New password must be at least 8 characters.',
            'password.regex' => 'New password must contain at least one uppercase and one lowercase letter.',
            'password.confirmed' => 'New password and confirmation do not match.',
        ]);

        $admin = Auth::guard('admin')->user();
        if (!Hash::check($request->input('current_password'), $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
        }

        $admin->password = Hash::make($request->input('password'));
        $admin->save();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Password changed successfully.']);
        }
        return redirect()->route('dashboard.admin.page')->with('success', 'Password changed successfully.');
    }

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

// DEPRECATED: showLogs() removed - use /dashboard/admin/audit-logs instead

public function login(Request $request)
{
    \Log::info('AdminController@login called - THIS SHOULD NOT BE USED ANYMORE');
    
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'login-type' => 'required|in:administrator'  // Changed from 'role' to 'login-type'
    ]);


    if (Auth::guard('admin')->attempt([
        'email' => $request->email,
        'password' => $request->password
    ])) {
        $admin = Auth::guard('admin')->user();
        
        // Update last login timestamp
        $admin->last_login_at = now();
        $admin->save();

        // Logging handled by LogSuccessfulLogin listener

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

    // Logging handled by UserObserver
    $user->save();

    // Send approval email (no need to save again)
    Mail::to($user->email)->send(new ApprovedMail($user->email,$companyId));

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
        $admin = Auth::guard('admin')->user();
        
        // Logging handled by LogLogout listener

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
