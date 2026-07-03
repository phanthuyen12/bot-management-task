<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Tag;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $customersQuery = Customer::query();

        return \Inertia\Inertia::render('Admin/Dashboard', [
            'stats' => [
                'userCount' => User::count(),
                'customerCount' => Customer::count(),
                'todayCustomerCount' => (clone $customersQuery)->whereDate('created_at', today())->count(),
                'convertedCustomerCount' => (clone $customersQuery)->where('status', 'converted')->count(),
                'serviceCount' => Service::count(),
                'tagCount' => Tag::count(),
            ],
            'topUsers' => User::withCount('customers')->orderByDesc('customers_count')->take(5)->get(),
            'recentCustomers' => Customer::with(['referralUser', 'service'])->latest()->take(6)->get(),
        ]);
    }
    public function unlinkTelegram(\Illuminate\Http\Request $request)
    {
        $user = $request->user();
        
        do {
            $key = 'TG-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(4)) . '-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(4));
        } while (User::where('telegram_key', $key)->exists());

        $user->update([
            'telegram_id' => null,
            'telegram_username' => null,
            'telegram_key' => $key,
        ]);

        return back()->with('success', 'Đã huỷ liên kết Telegram thành công. Mã Token của bạn đã được thay đổi.');
    }
}
