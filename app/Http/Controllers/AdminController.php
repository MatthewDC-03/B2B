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
use App\Models\logs;


class AdminController extends Controller
{

    protected $adminAuthService;

    public function __construct(AdminAuthService $adminAuthService)
    {
        $this->adminAuthService = $adminAuthService;
    }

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

    
    public function showLogs()
    {
    $logs = logs::with('user')->orderBy('created_at', 'desc')->paginate(50); // Adjust as needed
    return view('dashboard.admin.logs', compact('logs'));
    }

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
    $user->save();

    Mail::to($user->email)->send(new ApprovedMail($user->email,$companyId));
    $user->save();

    return response()->json([
        'success' => true,
        'message' => 'User approved successfully.',
        'company_Id' => $companyId
    ]);
}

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
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the CSRF token
        $request->session()->regenerateToken();

        // Redirect to the login page
        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
}
