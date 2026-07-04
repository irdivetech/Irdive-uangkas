<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\KasPeriod;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Data profil perusahaan (hardcoded untuk kebutuhan view).
     */
    private function companyProfile(): array
    {
        return [
            'name'        => 'IRDIVE',
            'division'    => 'Divisi Internal',
            'address'     => 'Jl. Teknologi Digital, Bandung',
            'email'       => 'hello@irdive.tech',
            'phone'       => '+62 800 1234 5678',
            'website'     => 'www.irdive.com',
            'description' => 'IRDIVE adalah perusahaan yang inovatif dalam teknologi & solusi kreatif. Sistem Uang Kas ini dikelola secara modern dan transparan untuk seluruh tim internal kami.',
            'logo_initials' => 'IR',
        ];
    }

    public function index()
    {
        // ── Ringkasan Keuangan ─────────────────────────────────────────────────
        $totalIncome = Transaction::where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');
        $currentBalance = $totalIncome - $totalExpense;

        // ── Statistik Bulan Ini ────────────────────────────────────────────────
        $thisMonthExpense = Transaction::where('type', 'expense')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $thisMonthIncome = Transaction::where('type', 'income')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        // ── Transaksi Terakhir ─────────────────────────────────────────────────
        $recentTransactions = Transaction::with(['category', 'creator'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // ── Total Transaksi ────────────────────────────────────────────────────
        $totalTransactions = Transaction::count();

        // ── Kas Aktif ────────────────────────────────────────────────────────
        $activeKasPeriods = KasPeriod::where('is_active', true)->count();

        return view('dashboard', [
            'company'            => $this->companyProfile(),
            'currentBalance'     => $currentBalance,
            'totalIncome'        => $totalIncome,
            'totalExpense'       => $totalExpense,
            'thisMonthExpense'   => $thisMonthExpense,
            'thisMonthIncome'    => $thisMonthIncome,
            'recentTransactions' => $recentTransactions,
            'totalTransactions'  => $totalTransactions,
            'activeKasPeriods'   => $activeKasPeriods,
        ]);
    }
}
