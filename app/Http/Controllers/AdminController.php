<?php

namespace App\Http\Controllers;

use App\Mail\ApprovedMail;
use App\Models\User;
use App\Models\Admin;
use App\Services\AdminAuthService;
use App\Services\SettingsService;
use App\Models\SystemSetting;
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
        /** @var SettingsService $settings */
        $settings = app(SettingsService::class);
        $data = [
            'buyer_type' => $settings->get('transaction_buyer_type', 'percentage'),
            'buyer_value' => $settings->get('transaction_buyer_value', config('wallet.buyer_fee_rate', 0.00)),
            'supplier_type' => $settings->get('transaction_supplier_type', 'percentage'),
            'supplier_value' => $settings->get('transaction_supplier_value', config('wallet.supplier_fee_rate', 0.00)),
            'site_title' => SystemSetting::get('site_name', 'B2B SYSTEM'),
        ];
        return view('dashboard.admin.settings', $data);
    }

    /**
     * Update platform transaction fees (buyer and supplier)
     */
    public function updateFees(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }

        $validated = $request->validate([
            'buyer_type' => ['required', 'in:percentage,flat'],
            'buyer_value' => ['required','numeric','min:0'],
            'supplier_type' => ['required', 'in:percentage,flat'],
            'supplier_value' => ['required','numeric','min:0'],
        ]);

        /** @var SettingsService $settings */
        $settings = app(SettingsService::class);
        $settings->set('transaction_buyer_type', $validated['buyer_type']);
        $settings->set('transaction_buyer_value', (string) $validated['buyer_value']);
        $settings->set('transaction_supplier_type', $validated['supplier_type']);
        $settings->set('transaction_supplier_value', (string) $validated['supplier_value']);

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Transaction fees updated successfully.');
    }

    /**
     * Update site branding (title displayed in the user navbar)
     */
    public function updateBranding(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            abort(403);
        }

        $validated = $request->validate([
            'site_title' => ['required','string','max:100'],
        ]);

        // Use SystemSetting model instead of SettingsService
        SystemSetting::set('site_name', $validated['site_title'], 'string', 'branding');

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Site title updated successfully.');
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

#region Web-Routes - DEPRECATED
    // DEPRECATED: Use Admin\UserAdminController@index instead
    // These methods have been consolidated into the new admin system
    // Kept temporarily for backward compatibility logging only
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

#region Approve-User - DEPRECATED
    // DEPRECATED: Use Admin\UserAdminController@approve instead
    // This functionality has been moved to the consolidated admin system
    // The generateCompanyId method is now in Admin\UserAdminController
#endregion

    /**
     * Admin logout
     */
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
}