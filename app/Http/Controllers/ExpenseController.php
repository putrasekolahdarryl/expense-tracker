<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    // =============================
    // LIST + DASHBOARD SUMMARY
    // =============================
    public function index()
    {
        // Ambil semua transaksi terbaru
        $expenses = Expense::orderBy('date', 'desc')->get();

        // Summary total
        $totalIncome  = Expense::where('type', 'income')->sum('amount');
        $totalExpense = Expense::where('type', 'expense')->sum('amount');
        $balance      = $totalIncome - $totalExpense;

        // Summary bulan ini
        $start = Carbon::now()->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        $incomeThisMonth = Expense::where('type', 'income')
            ->whereBetween('date', [$start, $end])
            ->sum('amount');

        $expenseThisMonth = Expense::where('type', 'expense')
            ->whereBetween('date', [$start, $end])
            ->sum('amount');

        return view('expenses.index', [
            'expenses'         => $expenses,
            'totalIncome'      => $totalIncome,
            'totalExpense'     => $totalExpense,
            'balance'          => $balance,
            'incomeThisMonth'  => $incomeThisMonth,
            'expenseThisMonth' => $expenseThisMonth,
        ]);
    }

    // =============================
    // SHOW CREATE FORM
    // =============================
    public function create()
    {
        return view('expenses.create');
    }

    // =============================
    // STORE NEW TRANSACTION
    // =============================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'amount'    => 'required|numeric|min:0',
            'type'      => 'required|in:income,expense',
            'category'  => 'nullable|string|max:255',
            'date'      => 'required|date',
        ]);

        Expense::create($validated);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    // =============================
    // DELETE
    // =============================
    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}
