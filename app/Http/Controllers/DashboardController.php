<?php

namespace App\Http\Controllers;

use App\Models\ErrorCategory;
use App\Models\HumanError;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalErrors = HumanError::count();
        $openErrors = HumanError::whereIn('status', ['open', 'investigating'])->count();
        $resolvedErrors = HumanError::whereIn('status', ['resolved', 'closed'])->count();
        $totalCategories = ErrorCategory::count();

        $errorsByCategory = ErrorCategory::withCount('humanErrors')
            ->orderByDesc('human_errors_count')
            ->get();

        $recentErrors = HumanError::with('category', 'unit')
            ->latest()
            ->take(10)
            ->get();

        $driver = DB::connection()->getDriverName();
        $dateExpr = $driver === 'mysql'
            ? "DATE_FORMAT(occurred_at, '%Y-%m')"
            : "strftime('%Y-%m', occurred_at)";

        $errorsByMonth = HumanError::selectRaw("{$dateExpr} as month, count(*) as total")
            ->groupBy(DB::raw($dateExpr))
            ->orderBy('month')
            ->get();

        return view('dashboard', compact(
            'totalErrors',
            'openErrors',
            'resolvedErrors',
            'totalCategories',
            'errorsByCategory',
            'recentErrors',
            'errorsByMonth'
        ));
    }
}
