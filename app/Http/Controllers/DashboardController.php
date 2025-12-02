<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Soma total
        $totalIncome = Income::sum('value');
        $totalExpense = Expense::sum('value');
        $balance = $totalIncome - $totalExpense;

        // Dados para o gráfico (últimos 6 meses)
        $months = collect([]);
        $incomeData = collect([]);
        $expenseData = collect([]);

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('m');
            $label = Carbon::now()->subMonths($i)->format('M');

            $months->push($label);

            $incomeData->push(
                Income::whereMonth('created_at', $month)->sum('value')
            );

            $expenseData->push(
                Expense::whereMonth('created_at', $month)->sum('value')
            );
        }

        return view('dashboard', [
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'months' => $months,
            'incomeData' => $incomeData,
            'expenseData' => $expenseData,
        ]);
    }
}
