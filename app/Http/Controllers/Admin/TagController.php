<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('customers')->orderBy('name')->paginate(12);

        return \Inertia\Inertia::render('Admin/Tags/Index', compact('tags'));
    }

    public function create()
    {
        return \Inertia\Inertia::render('Admin/Tags/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Tag::create($data);

        return redirect()->route('admin.tags.index')->with('success', 'Tạo thẻ thành công.');
    }

    public function edit(Tag $tag)
    {
        return \Inertia\Inertia::render('Admin/Tags/Edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $tag->update($data);

        return redirect()->route('admin.tags.index')->with('success', 'Cập nhật thẻ thành công.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('admin.tags.index')->with('success', 'Đã xoá thẻ.');
    }
}
