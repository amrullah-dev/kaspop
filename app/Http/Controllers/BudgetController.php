<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\SaveBudgetRequest;
use App\Models\Budget;
use Illuminate\Http\RedirectResponse;

final class BudgetController extends Controller
{
    public function __invoke(SaveBudgetRequest $request): RedirectResponse
    {
        $month = $request->validated('month');

        Budget::updateOrCreate(
            ['month' => $month.'-01'],
            ['amount' => $request->validated('amount')],
        );

        return redirect()->route('dashboard', ['month' => $month])->with('status', 'Budget tersimpan.');
    }
}
