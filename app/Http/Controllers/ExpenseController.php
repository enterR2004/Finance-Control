<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::where('user_id', Auth::id())->with('category')->get();
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('expenses.create', compact('categories'));
    }

    public function store(ExpenseRequest $request)
    {
        Expense::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'date' => $request->date,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Saída cadastrada.');
    }

    public function edit(Expense $expense)
    {
        $this->authorizeUser($expense);

        $categories = Category::where('user_id', Auth::id())->get();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        $this->authorizeUser($expense);

        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('success', 'Saída atualizada.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorizeUser($expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Saída apagada.');
    }

    private function authorizeUser($expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
