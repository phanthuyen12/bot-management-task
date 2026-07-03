<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('ref_code', 'like', "%{$search}%");
                });
            })
            ->withCount('customers')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return \Inertia\Inertia::render('Admin/Users/Index', compact('users', 'search'));
    }

    public function create()
    {
        return \Inertia\Inertia::render('Admin/Users/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'locked'])],
        ]);

        $refCode = $this->generateUniqueRefCode($data['name']);

        User::create([
            ...$data,
            'ref_code' => $refCode,
            'ref_link' => url('/r/' . $refCode),
            'telegram_key' => $this->generateTelegramKey(),
            'is_referral_enabled' => true,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Tạo user referral thành công.');
    }

    public function edit(User $user)
    {
        $user->loadCount('customers');

        return \Inertia\Inertia::render('Admin/Users/Edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'locked'])],
            'is_referral_enabled' => ['nullable', 'boolean'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        if (blank($user->ref_code)) {
            $user->ref_code = $this->generateUniqueRefCode($data['name']);
        }

        $data['is_referral_enabled'] = $request->boolean('is_referral_enabled');
        $data['ref_code'] = $user->ref_code;
        $data['ref_link'] = url('/r/' . $user->ref_code);
        $data['telegram_key'] = $user->telegram_key ?: $this->generateTelegramKey();

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật user thành công.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Đã xoá user.');
    }

    private function generateUniqueRefCode(string $name): string
    {
        $prefix = Str::upper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($name)), 0, 3) ?: 'USR');

        do {
            $code = $prefix . random_int(100, 999);
        } while (User::where('ref_code', $code)->exists());

        return $code;
    }

    private function generateTelegramKey(): string
    {
        do {
            $key = 'TG-' . Str::upper(Str::random(4)) . '-' . Str::upper(Str::random(4));
        } while (User::where('telegram_key', $key)->exists());

        return $key;
    }
}
