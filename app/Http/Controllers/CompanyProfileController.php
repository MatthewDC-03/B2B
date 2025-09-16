<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Products;
class CompanyProfileController extends Controller
{

#region Web-Routes
public function show()
{
    $user = auth()->user()->load(['primaryContact', 'secondaryContact']);
    $products = Products::all();
    return view('company.profile.show', compact('user','products'));
}

public function edit()
{
    $user = auth()->user()->load(['primaryContact', 'secondaryContact']);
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
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
           // Primary Contact
            'primary_contact.name' => 'required|string|max:255',
            'primary_contact.jobtitle' => 'required|string|max:255',
            'primary_contact.email' => 'required|email|max:255',
            'primary_contact.phone' => 'nullable|string|max:20',
                // Secondary Contact
            'secondary_contact.name' => 'nullable|string|max:255',
            'secondary_contact.jobtitle' => 'nullable|string|max:255',
            'secondary_contact.email' => 'nullable|email|max:255',
            'secondary_contact.phone' => 'nullable|string|max:20',

        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($user->logo_path) {
                Storage::disk('public')->delete($user->logo_path);
            }
        $validated['logo_path'] = $request->file('logo')->store('logos', 'public');

        }

      $user->update([
        'companyname' => $validated['companyname'],
           'industry' => $validated['industry'] === 'Other'
        ? $validated['other_industry']   // 👈 store actual input
        : $validated['industry'],
        'street_address' => $validated['street_address'],
        'country_id' => $validated['country_id'],
        'state_id' => $validated['state_id'],
        'city_id' => $validated['city_id'],
        'postal_code' => $validated['postal_code'] ?? null,
        'logo_path' => $validated['logo_path'] ?? $user->logo_path
    ]);

  // Update primary contact
    $user->contacts()->updateOrCreate(
        ['type' => 'primary'],
        [
            'name' => $validated['primary_contact']['name'],
            'jobtitle' => $validated['primary_contact']['jobtitle'],
            'email' => $validated['primary_contact']['email'],
            'phone' => $validated['primary_contact']['phone'] ?? null
        ]
    );

    // Update secondary contact
    $user->contacts()->updateOrCreate(
        ['type' => 'secondary'],
        [
            'name' => $validated['secondary_contact']['name'],
            'jobtitle' => $validated['secondary_contact']['jobtitle'],
            'email' => $validated['secondary_contact']['email'],
            'phone' => $validated['secondary_contact']['phone'] ?? null
        ]
    );

    return redirect()->route('company.profile.show')
        ->with('success', 'Company profile updated successfully.');

    }
#endregion
}
