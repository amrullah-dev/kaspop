<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\MonthlyReportService;
use App\Services\Reports\DonutChart;
use App\Support\MonthSelection;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class RecapController extends Controller
{
    public function __invoke(Request $request, MonthlyReportService $reports): View
    {
        $selection = MonthSelection::fromQuery($request->query('month'));
        $report = $reports->forMonth($selection->month);

        return view('recap', [
            'selection' => $selection,
            'report' => $report,
            'donutPaths' => DonutChart::paths($report->categories),
        ]);
    }
}
