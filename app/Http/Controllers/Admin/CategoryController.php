<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends AdminController
{
    public function index()
    {
        $categories = Category::withCount('courses')->orderBy('name_en')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return redirect()->route('admin.categories.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_en' => ['required', 'max:100'],
            'name_bn' => ['nullable', 'max:100'],
        ], $this->msgs());

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('ok', __('admin.saved'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name_en' => ['required', 'max:100'],
            'name_bn' => ['nullable', 'max:100'],
        ], $this->msgs());

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('ok', __('admin.saved'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('ok', __('admin.deleted'));
    }
}
