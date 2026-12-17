<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category->id));

        return redirect()->route('categories.index')->with('success', 'Kategori diubah.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request, $id = null): array
    {
        $request->merge(['slug' => Str::slug((string) $request->name)]);

        return $request->validate([
            'name' => 'required|max:100',
            'slug' => 'required|unique:categories,slug,' . $id,
        ], [
            'slug.unique' => 'Kategori itu sudah ada.',
            'slug.required' => 'Nama harus berisi huruf atau angka.',
        ]);
    }
}