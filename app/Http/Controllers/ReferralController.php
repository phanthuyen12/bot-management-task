<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function show(string $refCode, Request $request)
    {
        $user = User::where('ref_code', $refCode)
            ->where('status', 'active')
            ->where('is_referral_enabled', true)
            ->firstOrFail();

        $request->session()->put('ref_code', $user->ref_code);
        $request->session()->put('ref_user_id', $user->id);

        $services = Service::where('status', 'active')->orderBy('name')->get();

        return view('referral.register', compact('user', 'services'));
    }
}
