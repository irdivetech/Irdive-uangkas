<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\KasPayment;
use App\Models\KasPeriod;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasPaymentController extends Controller
{
    /**
     * Tampilkan semua periode kas.
     */
    public function index()
    {
        $periods = KasPeriod::withCount([
            'kasPayments as paid_count'   => fn ($q) => $q->where('status', 'paid'),
            'kasPayments as unpaid_count' => fn ($q) => $q->where('status', 'unpaid'),
        ])
            ->orderByDesc('start_date')
            ->get();

        return view('kas.index', compact('periods'));
    }

    public function show(int $periodId)
    {
        $period = KasPeriod::findOrFail($periodId);
        $currentUserId = auth()->id() ?? 1;
        $currentUser = User::find($currentUserId);
        $isAdmin = $currentUser && in_array($currentUser->role, ['admin', 'bendahara']);

        // Total terkumpul di periode ini
        $totalCollected = KasPayment::where('period_id', $periodId)->sum('total_paid');

        if (!$isAdmin) {
            $myPayment = KasPayment::firstOrCreate(
                ['user_id' => $currentUserId, 'period_id' => $periodId],
                ['total_paid' => 0, 'status' => 'unpaid']
            );
            
            return view('kas.show', compact(
                'period', 'myPayment', 'totalCollected', 'isAdmin', 'currentUser'
            ));
        }

        // Karyawan yang SUDAH LUNAS
        $paidPayments = KasPayment::with('user')
            ->where('period_id', $periodId)
            ->where('status', 'paid')
            ->orderBy('last_paid_at', 'asc')
            ->get();

        // Karyawan yang MENCICIL (Partial)
        $partialPayments = KasPayment::with('user')
            ->where('period_id', $periodId)
            ->where('status', 'partial')
            ->orderBy('last_paid_at', 'desc')
            ->get();

        // Cari angota yang belum punya record atau status unpaid
        // Untuk simpelnya, kita ambil user yg belum mencapai partial atau paid
        $activeUserIds = KasPayment::where('period_id', $periodId)
            ->whereIn('status', ['paid', 'partial'])
            ->pluck('user_id')
            ->toArray();
            
        $unpaidMembers = User::where('is_active', true)
            ->whereNotIn('id', $activeUserIds)
            ->orderBy('name')
            ->get();

        return view('kas.show', compact(
            'period',
            'paidPayments',
            'partialPayments',
            'unpaidMembers',
            'totalCollected',
            'isAdmin',
            'currentUser'
        ));
    }

    /**
     * Catat pembayaran / cicilan kas seorang anggota.
     * Menggunakan DB::transaction untuk atomicity.
     */
    public function store(Request $request)
    {
        $currentUserId = auth()->id() ?? 1;
        $currentUser = User::find($currentUserId);
        $isAdmin = $currentUser && in_array($currentUser->role, ['admin', 'bendahara']);

        $request->validate([
            'period_id'        => ['required', 'exists:kas_periods,id'],
            'amount'           => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'description'      => ['nullable', 'string', 'max:255'],
        ]);
        
        $targetUserId = $isAdmin && $request->filled('user_id') ? $request->user_id : $currentUserId;

        $period = KasPeriod::findOrFail($request->period_id);

        // Ambil atau buat record payment untuk user ini di periode ini
        $kasPayment = KasPayment::firstOrCreate(
            ['user_id' => $targetUserId, 'period_id' => $request->period_id],
            ['total_paid' => 0, 'status' => 'unpaid']
        );

        if ($kasPayment->status === 'paid') {
            return redirect()
                ->route('kas.show', $request->period_id)
                ->with('error', 'Status pembayaran sudah lunas sepenuhnya untuk periode ini.');
        }

        $category = Category::where('type', 'income')->first();

        DB::transaction(function () use ($request, $period, $category, $kasPayment, $currentUserId, $targetUserId) {
            $user = User::findOrFail($targetUserId);
            
            // 1. Buat transaksi (catatan cicilan)
            Transaction::create([
                'category_id'      => $category->id ?? null,
                'kas_period_id'    => $period->id,
                'created_by'       => 1, // hardcode sementara
                'type'             => 'income',
                'amount'           => $request->amount,
                'description'      => $request->description ?? 'Cicilan / Bayar Kas – ' . $user->name,
                'receipt_image'    => null,
                'transaction_date' => $request->transaction_date,
            ]);

            // 2. Update status KasPayment (tambah ke total_paid)
            $newTotal = $kasPayment->total_paid + $request->amount;
            $newStatus = ($newTotal >= $period->amount_due) ? 'paid' : 'partial';

            $kasPayment->update([
                'total_paid'   => $newTotal,
                'status'       => $newStatus,
                'last_paid_at' => now(),
            ]);
        });

        return redirect()
            ->route('kas.show', $request->period_id)
            ->with('success', 'Pembayaran Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil dicatat.');
    }

    /**
     * Membuat Periode Kas Baru
     */
    public function storePeriod(Request $request)
    {
        $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            'amount_due' => ['required', 'numeric', 'min:1'],
            'is_active'  => ['nullable'],
        ]);

        KasPeriod::create([
            'name'       => $request->name,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'amount_due' => $request->amount_due,
            'is_active'  => $request->has('is_active') ? true : false,
        ]);

        return back()->with('success', 'Periode Kas berhasil dibuat.');
    }

    /**
     * Hapus Periode Kas
     */
    public function destroyPeriod(KasPeriod $period)
    {
        if ($period->kasPayments()->exists()) {
            return back()->with('error', 'Periode Kas tidak bisa dihapus karena sudah memiliki riwayat pembayaran anggota.');
        }

        $period->delete();
        return back()->with('success', 'Periode Kas berhasil dihapus.');
    }
}
