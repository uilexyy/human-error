<?php

namespace App\Http\Controllers;

use App\Exports\HumanErrorExport;
use App\Models\ErrorCategory;
use App\Models\HumanError;
use App\Models\Unit;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = HumanError::with('category', 'unit');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_name')) {
            $query->where('employee_name', 'like', "%{$request->employee_name}%");
        }

        if ($request->filled('unit_id')) {
            $query->where('unit_id', $request->unit_id);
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

        $errors = $query->latest('occurred_at')->paginate(20);

        $categories = ErrorCategory::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $statuses = ['open', 'investigating', 'resolved', 'closed'];

        $totalErrors = HumanError::count();
        $filteredTotal = $errors->total();

        return view('reports.index', compact(
            'errors', 'categories', 'units', 'statuses',
            'totalErrors', 'filteredTotal'
        ));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['status', 'employee_name', 'unit_id', 'error_category_id', 'date_from', 'date_to']);

        $filename = 'laporan-human-error-'.now()->format('Y-m-d-His').'.xlsx';

        return Excel::download(new HumanErrorExport($filters), $filename);
    }
}
