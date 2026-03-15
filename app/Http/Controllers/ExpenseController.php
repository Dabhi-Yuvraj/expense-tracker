<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::all();
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        Expense::create($request->all());
        return redirect('/expenses')->with('success','Expense Added');
    }

    public function destroy($id)
    {
        Expense::find($id)->delete();
        return redirect('/expenses');
    }
}
