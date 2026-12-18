<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('courses')->orderBy('name')->get();

        return view('instructor.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('instructor.categories.create');
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('instructor.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('instructor.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category->id));

        return redirect()->route('instructor.categories.index')->with('success', 'Kategori diubah.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('instructor.categories.index')->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request, $id = null): array
    {
        $request->merge(['slug' => Str::slug((string) $request->name)]);

        return $request->validate([
            'name' => 'required|max:100',
            'slug' => 'required|unique:categories,slug,' . $id,
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'slug.unique' => 'Kategori itu sudah ada.',
            'slug.required' => 'Nama harus berisi huruf atau angka.',
        ]);
    }
}
