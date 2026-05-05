<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // ── List ──────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Category::with('createdBy');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->latest()->paginate(15)->withQueryString();
        $total      = Category::count();

        return view('admin.categories.index', compact('categories', 'total'));
    }

    // ── Create Form ───────────────────────────────────────────────────────────
    public function create()
    {
        return view('admin.categories.create');
    }

    // ── Store ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ], [
            'name.unique' => 'This category name already exists.',
        ]);

        $data['created_by'] = auth()->id();

        $category = Category::create($data);

        ActivityLog::record('created_category', $category->name);

        return redirect()->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" added successfully.");
    }

    // ── Edit Form ─────────────────────────────────────────────────────────────
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // ── Update ────────────────────────────────────────────────────────────────
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ], [
            'name.unique' => 'This category name already exists.',
        ]);

        $category->update($data);

        ActivityLog::record('updated_category', $category->name);

        return redirect()->route('admin.categories.index')
            ->with('success', "Category \"{$category->name}\" updated successfully.");
    }

    // ── Delete ────────────────────────────────────────────────────────────────
    public function destroy(Category $category)
    {
        $name = $category->name;
        $category->delete();

        ActivityLog::record('deleted_category', $name);

        return redirect()->route('admin.categories.index')
            ->with('success', "Category \"{$name}\" deleted.");
    }
}
