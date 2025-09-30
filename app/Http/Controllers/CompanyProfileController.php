<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Products;
use App\Services\ImageService;
use Illuminate\Support\Facades\DB;
class CompanyProfileController extends Controller
{

#region Role-helpers
    protected function ensureRole(string $expected): void
    {
        $user = auth()->user();
        if (!$user || strtolower((string)$user->role) !== strtolower($expected)) {
            abort(403, 'Unauthorized');
        }
    }

    // Buyer wrappers
    public function showBuyer() { $this->ensureRole('buyer'); return $this->show(); }
    public function editBuyer() { $this->ensureRole('buyer'); return $this->edit(); }
    public function updateBuyer(Request $request) { $this->ensureRole('buyer'); return $this->update($request); }

    // Supplier wrappers
    public function showSupplier() { $this->ensureRole('supplier'); return $this->show(); }
    public function editSupplier() { $this->ensureRole('supplier'); return $this->edit(); }
    public function updateSupplier(Request $request) { $this->ensureRole('supplier'); return $this->update($request); }
#endregion
#region Web-Routes
public function show()
{
    $user = auth()->user()->load(['primaryContact', 'secondaryContact', 'country', 'state', 'city']);
    $products = Products::all();
    return view('company.profile.show', compact('user','products'));
}

public function edit()
{
    $user = auth()->user()->load(['primaryContact', 'secondaryContact', 'country', 'state', 'city']);
    $countries = Country::all();
    $states = $user->country ? $user->country->states : collect([]);
    $cities = $user->state ? $user->state->cities : collect([]);
    $products = Products::all();
    return view('company.profile.edit', compact('user', 'countries', 'states', 'cities', 'products'));
}

#endregion

#region Edit-Update
    public function update(Request $request)
    {
        $user = auth()->user();

            $validated = $request->validate([
            'companyname' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'other_industry' => 'nullable|string|max:255',
            'street_address' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'postal_code' => 'nullable|string|max:20',
            // Optional email/phone updates; enforce uniqueness excluding current user
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:25|unique:users,phone,' . $user->id,
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'remove_logo' => 'nullable|boolean',
           // Primary Contact
            // Primary Contact (now optional)
            'primary_contact.name' => 'nullable|string|max:255',
            'primary_contact.jobtitle' => 'nullable|string|max:255',
            'primary_contact.email' => 'nullable|email|max:255',
            'primary_contact.phone' => 'nullable|string|max:20',
            // Secondary Contact (optional)
            'secondary_contact.name' => 'nullable|string|max:255',
            'secondary_contact.jobtitle' => 'nullable|string|max:255',
            'secondary_contact.email' => 'nullable|email|max:255',
            'secondary_contact.phone' => 'nullable|string|max:20',

        ]);

        // Handle logo removal or replacement via Supabase private storage
        $logoPath = $user->logo_path;
        try {
            /** @var ImageService $images */
            $images = app(ImageService::class);

            // Remove logo if requested
            if ($request->boolean('remove_logo') && $logoPath) {
                $images->deleteByStoredPath($logoPath);
                $logoPath = null;
            }

            // Upload new logo if provided
            if ($request->hasFile('logo')) {
                // If there is an old one (and not already removed), delete it first
                if (!empty($logoPath)) {
                    $images->deleteByStoredPath($logoPath);
                }
                $logoPath = $images->uploadCompanyLogo($request->file('logo'), (int) $user->id);
            }
        } catch (\Throwable $e) {
            // Log and continue without breaking other profile updates
            report($e);
            return back()->withErrors(['logo' => 'Failed to process logo: ' . $e->getMessage()])->withInput();
        }

        // Wrap DB mutations in a transaction for consistency
        DB::transaction(function () use ($user, $validated, $logoPath) {
            // Compute safe industry value to avoid null assignment when 'Other' is selected without details
            $industryValue = $validated['industry'] === 'Other'
                ? (trim((string)($validated['other_industry'] ?? '')) !== ''
                    ? $validated['other_industry']
                    : 'Other')
                : $validated['industry'];
            $user->update([
                'companyname' => $validated['companyname'],
                'industry' => $industryValue,
                'street_address' => $validated['street_address'],
                'country_id' => $validated['country_id'],
                'state_id' => $validated['state_id'],
                'city_id' => $validated['city_id'],
                'postal_code' => $validated['postal_code'] ?? null,
                'logo_path' => $logoPath
            ]);

            // Update optional email/phone if provided
            if (!empty($validated['email'] ?? null)) {
                $user->email = $validated['email'];
            }
            if (!empty($validated['phone'] ?? null)) {
                $user->phone = $validated['phone'];
            }
            if ($user->isDirty(['email','phone'])) {
                $user->save();
            }

            // Update or delete primary contact
            $pc = $validated['primary_contact'] ?? [];
            $pcAllEmpty = empty(trim((string)($pc['name'] ?? ''))) && empty(trim((string)($pc['jobtitle'] ?? ''))) && empty(trim((string)($pc['email'] ?? ''))) && empty(trim((string)($pc['phone'] ?? '')));
            if ($pcAllEmpty) {
                $user->contacts()->where('type', 'primary')->delete();
            } else {
                $user->contacts()->updateOrCreate(
                    ['type' => 'primary'],
                    [
                        'name' => $pc['name'] ?? null,
                        'jobtitle' => $pc['jobtitle'] ?? null,
                        'email' => $pc['email'] ?? null,
                        'phone' => $pc['phone'] ?? null,
                    ]
                );
            }

            // Update or delete secondary contact
            $sc = $validated['secondary_contact'] ?? [];
            $scAllEmpty = empty(trim((string)($sc['name'] ?? ''))) && empty(trim((string)($sc['jobtitle'] ?? ''))) && empty(trim((string)($sc['email'] ?? ''))) && empty(trim((string)($sc['phone'] ?? '')));
            if ($scAllEmpty) {
                $user->contacts()->where('type', 'secondary')->delete();
            } else {
                $user->contacts()->updateOrCreate(
                    ['type' => 'secondary'],
                    [
                        'name' => $sc['name'] ?? null,
                        'jobtitle' => $sc['jobtitle'] ?? null,
                        'email' => $sc['email'] ?? null,
                        'phone' => $sc['phone'] ?? null,
                    ]
                );
            }
        });

        // Persist a denormalized snapshot of the address for fast reads (optional, non-blocking)
        try {
            $country = Country::find($validated['country_id']);
            $state = State::find($validated['state_id']);
            $city = City::find($validated['city_id']);
            $addressPayload = [
                'street_address' => $validated['street_address'],
                'postal_code' => $validated['postal_code'] ?? null,
                'country' => [ 'id' => $validated['country_id'], 'name' => $country?->name ],
                'state' => [ 'id' => $validated['state_id'], 'name' => $state?->name ],
                'city' => [ 'id' => $validated['city_id'], 'name' => $city?->name ],
            ];
            // Ensure JSON encoding to be compatible with text/jsonb columns without casts
            User::where('id', $user->id)->update(['address_json' => json_encode($addressPayload)]);
        } catch (\Throwable $e) {
            report($e);
            // Non-fatal: continue without blocking profile update
        }

        $role = strtolower((string) ($user->role ?? ''));
        $targetRoute = 'company.profile.show';
        if ($role === 'supplier') {
            $targetRoute = 'supplier.profile.show';
        } elseif ($role === 'buyer') {
            $targetRoute = 'buyer.profile.show';
        }
        return redirect()->route($targetRoute)
            ->with('success', 'Company profile updated successfully.');

    }
#endregion
}
