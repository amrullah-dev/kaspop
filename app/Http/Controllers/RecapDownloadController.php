<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\TransactionCsv;
use App\Support\MonthSelection;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class RecapDownloadController extends Controller
{
    public function __invoke(Request $request, TransactionCsv $csv): StreamedResponse
    {
        $selection = MonthSelection::fromQuery($request->query('month'));

        return response()->streamDownload(
            fn () => $csv->write(fopen('php://output', 'w'), $selection->month),
            "kaspop-{$selection->key()}.csv",
            ['Content-Type' => 'text/csv; charset=UTF-8'],
        );
    }
}
