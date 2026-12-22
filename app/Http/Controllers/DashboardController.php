<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\HistoryFilter;
use App\Models\Category;
use App\Services\MonthlyReportService;
use App\Services\Reports\ChartScale;
use App\Services\TransactionHistory;
use App\Support\MonthSelection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, MonthlyReportService $reports, TransactionHistory $history): View
    {
        $selection = MonthSelection::fromQuery($request->query('month'));
        $filterValue = $request->query('filter');
        $filter = HistoryFilter::tryFrom(is_string($filterValue) ? $filterValue : '') ?? HistoryFilter::All;
        $searchValue = $request->query('q');
        $search = is_string($searchValue) ? mb_substr(trim($searchValue), 0, 80) : '';
        $report = $reports->forMonth($selection->month);

        return view('dashboard', [
            'selection' => $selection,
            'report' => $report,
            'scale' => ChartScale::forWeeks($report->weeks),
            'filter' => $filter,
            'search' => $search,
            'transactions' => $history->forMonth($selection->month, $filter, $search),
            'categoriesByType' => Category::query()->orderBy('id')->get()
                ->groupBy(fn (Category $category): string => $category->type->value),
        ]);
    }
}
