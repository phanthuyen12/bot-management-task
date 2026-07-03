<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'service_id' => ['nullable', 'exists:services,id'],
            'note' => ['nullable', 'string'],
        ]);

        $refCode = $request->session()->get('ref_code');
        $refUserId = $request->session()->get('ref_user_id');

        if ($refCode && $refUserId) {
            $user = User::whereKey($refUserId)
                ->where('ref_code', $refCode)
                ->where('status', 'active')
                ->where('is_referral_enabled', true)
                ->first();

            if ($user) {
                $data['ref_user_id'] = $user->id;
                $data['ref_code'] = $user->ref_code;
            }
        }

        $data['status'] = 'new';
        $data['source'] = $data['ref_code'] ?? 'direct';

        Customer::create($data);

        return redirect()->back()->with('success', 'Đăng ký thành công. Chúng tôi sẽ liên hệ với bạn sớm.');
    }
}
