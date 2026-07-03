<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $statuses = $this->statuses();
        $filters = [
            'search'     => $request->string('search')->toString(),
            'user_id'    => $request->string('user_id')->toString(),
            'status'     => $request->string('status')->toString(),
            'tag_id'     => $request->string('tag_id')->toString(),
            'service_id' => $request->string('service_id')->toString(),
        ];

        $isAdmin = Auth::user()->role === 'admin';

        $customers = Customer::with(['referralUser', 'service', 'tags'])
            // Non-admin only sees their own customers
            ->when(! $isAdmin, fn ($query) => $query->where('ref_user_id', Auth::id()))
            ->when($filters['search'], function ($query) use ($filters) {
                $query->where(function ($inner) use ($filters) {
                    $inner->where('full_name', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('phone', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('email', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when($isAdmin && $filters['user_id'], fn ($query) => $query->where('ref_user_id', $filters['user_id']))
            ->when($filters['status'], fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['service_id'], fn ($query) => $query->where('service_id', $filters['service_id']))
            ->when($filters['tag_id'], fn ($query) => $query->whereHas('tags', fn ($tagQuery) => $tagQuery->where('tags.id', $filters['tag_id'])))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $users = $isAdmin ? User::orderBy('name')->get() : collect();
        $tags = Tag::orderBy('name')->get();
        $services = Service::orderBy('name')->get();

        $statsQuery = Customer::query();
        if (! $isAdmin) {
            $statsQuery->where('ref_user_id', Auth::id());
        }
        $stats = [
            'total'     => (clone $statsQuery)->count(),
            'new'       => (clone $statsQuery)->where('status', 'new')->count(),
            'converted' => (clone $statsQuery)->where('status', 'converted')->count(),
            'spam'      => (clone $statsQuery)->where('status', 'spam')->count(),
        ];

        return \Inertia\Inertia::render('Admin/Customers/Index', compact('customers', 'users', 'tags', 'services', 'statuses', 'filters', 'stats', 'isAdmin'));
    }

    public function edit(Customer $customer)
    {
        $this->authorizeCustomer($customer);

        $customer->load('tags');
        $users = User::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        $statuses = $this->statuses();
        $isAdmin = Auth::user()->role === 'admin';

        return \Inertia\Inertia::render('Admin/Customers/Edit', compact('customer', 'users', 'tags', 'services', 'statuses', 'isAdmin'));
    }

    public function update(Request $request, Customer $customer)
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Bạn không có quyền chỉnh sửa.');

        $data = $request->validate([
            'full_name'  => ['required', 'string', 'max:255'],
            'phone'      => ['required', 'string', 'max:50'],
            'email'      => ['nullable', 'email', 'max:255'],
            'service_id' => ['nullable', 'exists:services,id'],
            'ref_user_id'=> ['nullable', 'exists:users,id'],
            'status'     => ['required', Rule::in(array_keys($this->statuses()))],
            'note'       => ['nullable', 'string'],
            'tag_ids'    => ['nullable', 'array'],
            'tag_ids.*'  => ['exists:tags,id'],
        ]);

        $customer->update($data);
        $customer->tags()->sync($request->input('tag_ids', []));

        return redirect()->route('admin.customers.index')->with('success', 'Cập nhật khách hàng thành công.');
    }

    public function destroy(Customer $customer)
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Bạn không có quyền xoá.');

        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', 'Đã xoá khách hàng.');
    }

    private function authorizeCustomer(Customer $customer): void
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $customer->ref_user_id !== $user->id) {
            abort(403, 'Bạn không có quyền xem khách hàng này.');
        }
    }

    private function statuses(): array
    {
        return [
            'new'           => 'Mới đăng ký',
            'contacted'     => 'Đã liên hệ',
            'consulting'    => 'Đang tư vấn',
            'potential'     => 'Tiềm năng',
            'converted'     => 'Đã mua dịch vụ',
            'not_interested'=> 'Không quan tâm',
            'spam'          => 'Spam',
        ];
    }
}
