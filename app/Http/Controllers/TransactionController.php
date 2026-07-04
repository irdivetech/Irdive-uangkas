<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $currentUserId = auth()->id() ?? 1;

        $query = Transaction::with(['category', 'creator'])
            ->where('created_by', $currentUserId)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $transactions = $query->paginate(15)->withQueryString();

        // Summary stats (filtered scope)
        $base = Transaction::where('created_by', $currentUserId)->when(
            $request->filled('type') && in_array($request->type, ['income', 'expense']),
            fn($q) => $q->where('type', $request->type)
        )->when(
            $request->filled('category_id'),
            fn($q) => $q->where('category_id', $request->category_id)
        )->when(
            $request->filled('date_from'),
            fn($q) => $q->whereDate('transaction_date', '>=', $request->date_from)
        )->when(
            $request->filled('date_to'),
            fn($q) => $q->whereDate('transaction_date', '<=', $request->date_to)
        )->when(
            $request->filled('search'),
            fn($q) => $q->where('description', 'like', '%' . $request->search . '%')
        );

        $totalIncome  = (clone $base)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $base)->where('type', 'expense')->sum('amount');
        $netBalance   = $totalIncome - $totalExpense;

        $categories  = Category::orderBy('type')->orderBy('name')->get();
        $users        = User::where('is_active', true)->orderBy('name')->get();

        return view('transactions.index', compact(
            'transactions',
            'categories',
            'users',
            'totalIncome',
            'totalExpense',
            'netBalance'
        ));
    }

}
