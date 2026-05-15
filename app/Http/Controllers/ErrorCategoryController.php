<?php

namespace App\Http\Controllers;

use App\Models\ErrorCategory;
use Illuminate\Http\Request;

class ErrorCategoryController extends Controller
{
    public function index()
    {
        $categories = ErrorCategory::withCount('humanErrors')
            ->orderBy('name')
            ->paginate(10);

        return view('error_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('error_categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:error_categories',
            'description' => 'nullable|string',
            'severity_level' => 'required|in:low,medium,high,critical',
            'color' => 'nullable|string|max:7',
        ]);

        ErrorCategory::create($validated);

        return to_route('error-categories.index')
            ->with('success', 'Kategori error berhasil ditambahkan.');
    }

    public function edit(ErrorCategory $errorCategory)
    {
        return view('error_categories.edit', compact('errorCategory'));
    }

    public function update(Request $request, ErrorCategory $errorCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:error_categories,name,'.$errorCategory->id,
            'description' => 'nullable|string',
            'severity_level' => 'required|in:low,medium,high,critical',
            'color' => 'nullable|string|max:7',
        ]);

        $errorCategory->update($validated);

        return to_route('error-categories.index')
            ->with('success', 'Kategori error berhasil diperbarui.');
    }

    public function destroy(ErrorCategory $errorCategory)
    {
        $errorCategory->delete();

        return to_route('error-categories.index')
            ->with('success', 'Kategori error berhasil dihapus.');
    }
}
