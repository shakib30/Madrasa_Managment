<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ProfileBankController extends Controller
{
    /**
     * Update the user's banking information (via their associated Staff record).
     */
    public function update(Request $request)
    {
        $user = $request->user();

        // Ensure user has a staff record
        if (!$user->staff) {
            return back()->with('error', 'No staff record found for this user.');
        }

        $validated = $request->validate([
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account_name' => ['nullable', 'string', 'max:255'],
            'bank_account_no' => ['nullable', 'string', 'max:255'],
            'bank_branch' => ['nullable', 'string', 'max:255'],
            'mobile_banking_provider' => ['nullable', 'string', 'max:50'],
            'mobile_banking_number' => ['nullable', 'string', 'max:20'],
        ]);

        $user->staff->update($validated);

        return Redirect::route('profile.edit')->with('status', 'banking-updated');
    }
}
