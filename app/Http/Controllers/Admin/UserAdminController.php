<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AdminAuditLog;
use App\Mail\ApprovedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class UserAdminController extends Controller
{
    /**
     * Display a listing of users with filters
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;

        $query = User::with(['country', 'state', 'city', 'wallet'])
            ->orderByDesc('created_at');

        // Filter by role
        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        // Filter by approval status
        if ($request->has('is_approved')) {
            $query->where('is_approved', $request->query('is_approved') === '1');
        }

        // Filter by activation status
        if ($request->has('is_activated')) {
            $query->where('is_activated', $request->query('is_activated') === '1');
        }

        // Filter by user status
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        // Filter by industry
        if ($industry = $request->query('industry')) {
            $query->where('industry', $industry);
        }

        // Search by company name, email, or phone
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('companyname', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company_id', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate($perPage)->appends($request->query());

        // Get statistics
        $stats = [
            'total' => User::count(),
            'pending_approval' => User::where('is_approved', false)->where('is_activated', true)->count(),
            'buyers' => User::where('role', 'buyer')->count(),
            'suppliers' => User::where('role', 'supplier')->count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
        ];

        return view('dashboard.admin.users.index', compact('users', 'stats', 'perPage'));
    }

    /**
     * Show user details
     */
    public function show($id)
    {
        $user = User::with([
            'country',
            'state',
            'city',
            'wallet',
            'products' => fn($q) => $q->latest()->limit(10),
            'buyerOrders' => fn($q) => $q->latest()->limit(10),
            'sellerOrders' => fn($q) => $q->latest()->limit(10),
        ])->findOrFail($id);

        return view('dashboard.admin.users.show', compact('user'));
    }

    /**
     * Approve a user
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);

        if ($user->is_approved) {
            return response()->json([
                'success' => false,
                'message' => 'User is already approved.',
            ], 400);
        }

        DB::beginTransaction();
        try {
            $oldValues = $user->only(['is_approved', 'company_id']);

            // Generate company ID
            $companyId = $this->generateCompanyId($user->role);
            $user->is_approved = true;
            $user->company_id = $companyId;
            $user->status = 'active';
            $user->save();

            // Logging handled by UserObserver

            // Send approval email
            Mail::to($user->email)->send(new ApprovedMail($user->email, $companyId));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User approved successfully.',
                'companyId' => $companyId,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve user: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reject/Disapprove a user
     */
    public function reject($id)
    {
        $user = User::findOrFail($id);

        DB::beginTransaction();
        try {
            $user->is_approved = false;
            $user->status = 'inactive';
            $user->save();

            // Logging handled by UserObserver

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User rejected successfully.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject user: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reset user password (generate temporary password)
     */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        DB::beginTransaction();
        try {
            // Generate temporary password
            $tempPassword = 'Temp' . rand(100000, 999999) . '!';
            $user->password = bcrypt($tempPassword);
            $user->save();

            // Logging handled by UserObserver

            DB::commit();

            // In production, send this via email instead of returning it
            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully.',
                'temporary_password' => $tempPassword, // Remove in production
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset password: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate unique company ID
     */
    private function generateCompanyId($role): string
    {
        do {
            $roleCode = $role === 'supplier' ? '11' : '22';
            $industryCode = '11';
            $randomDigits = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $companyId = $roleCode . $industryCode . $randomDigits;
            $exists = User::where('company_id', $companyId)->exists();
        } while ($exists);

        return $companyId;
    }
}
