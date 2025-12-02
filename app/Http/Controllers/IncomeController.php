<?php

namespace App\Http\Controllers;

use App\Http\Requests\IncomeRequest;
use App\Models\Income;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::where('user_id', Auth::id())->with('category')->get();
        return view('incomes.index', compact('incomes'));
    }

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('incomes.create', compact('categories'));
    }

    public function store(IncomeRequest $request)
    {
        Income::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()->route('incomes.index')->with('success', 'Entrada cadastrada.');
    }

    public function edit(Income $income)
    {
        $this->authorizeUser($income);

        $categories = Category::where('user_id', Auth::id())->get();
        return view('incomes.edit', compact('income', 'categories'));
    }

    public function update(IncomeRequest $request, Income $income)
    {
        $this->authorizeUser($income);

        $income->update($request->validated());

        return redirect()->route('incomes.index')->with('success', 'Entrada atualizada.');
    }

    public function destroy(Income $income)
    {
        $this->authorizeUser($income);
        $income->delete();

        return redirect()->route('incomes.index')->with('success', 'Entrada apagada.');
    }

    private function authorizeUser($income)
    {
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
