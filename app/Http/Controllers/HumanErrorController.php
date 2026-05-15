<?php

namespace App\Http\Controllers;

use App\Models\ErrorCategory;
use App\Models\HumanError;
use App\Models\Unit;
use Illuminate\Http\Request;

class HumanErrorController extends Controller
{
    public function index(Request $request)
    {
        $query = HumanError::with('category', 'unit');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('root_cause', 'like', "%{$search}%")
                    ->orWhere('employee_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('error_category_id')) {
            $query->where('error_category_id', $request->error_category_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('occurred_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('occurred_at', '<=', $request->date_to);
        }

        $errors = $query->latest()->paginate(15);

        $categories = ErrorCategory::orderBy('name')->get();
        $statuses = ['open', 'investigating', 'resolved', 'closed'];

        return view('human_errors.index', compact('errors', 'categories', 'statuses'));
    }

    public function create()
    {
        $categories = ErrorCategory::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('human_errors.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:255',
            'unit_id' => 'required|exists:units,id',
            'error_category_id' => 'required|exists:error_categories,id',
            'description' => 'required|string',
            'root_cause' => 'nullable|string',
            'impact' => 'nullable|string',
            'action_taken' => 'nullable|string',
            'status' => 'required|in:open,investigating,resolved,closed',
            'occurred_at' => 'required|date',
            'resolved_at' => 'nullable|date',
        ]);

        HumanError::create($validated);

        return to_route('human-errors.index')
            ->with('success', 'Catatan error berhasil ditambahkan.');
    }

    public function show(HumanError $humanError)
    {
        $humanError->load('category', 'unit');

        return view('human_errors.show', compact('humanError'));
    }

    public function edit(HumanError $humanError)
    {
        $categories = ErrorCategory::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('human_errors.edit', compact('humanError', 'categories', 'units'));
    }

    public function update(Request $request, HumanError $humanError)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:255',
            'unit_id' => 'required|exists:units,id',
            'error_category_id' => 'required|exists:error_categories,id',
            'description' => 'required|string',
            'root_cause' => 'nullable|string',
            'impact' => 'nullable|string',
            'action_taken' => 'nullable|string',
            'status' => 'required|in:open,investigating,resolved,closed',
            'occurred_at' => 'required|date',
            'resolved_at' => 'nullable|date',
        ]);

        $humanError->update($validated);

        return to_route('human-errors.index')
            ->with('success', 'Catatan error berhasil diperbarui.');
    }

    public function destroy(HumanError $humanError)
    {
        $humanError->delete();

        return to_route('human-errors.index')
            ->with('success', 'Catatan error berhasil dihapus.');
    }
}
