<?php
// ====================================
// app/Http/Controllers/Admin/AdminWithdrawalsController.php
// ====================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminWithdrawalsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display withdrawals page
     */
    public function index()
    {
        $user = Auth::user();
        
        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalWithdrawn = $withdrawals->where('status', 'completed')->sum('amount');
        $pendingAmount = $withdrawals->where('status', 'pending')->sum('amount');
        $availableBalance = $user->balance - $pendingAmount;

        $stats = [
            'total_balance' => $user->balance,
            'total_withdrawn' => $totalWithdrawn,
            'available_balance' => $availableBalance,
            'pending_amount' => $pendingAmount,
            'pending_withdrawals' => $withdrawals->where('status', 'pending')->count(),
        ];

        return view('admin.withdrawals.index', compact('withdrawals', 'stats'));
    }

    /**
     * Show withdrawal form
     */
    public function create()
    {
        $user = Auth::user();
        
        $pendingWithdrawals = Withdrawal::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');
        
        $availableBalance = $user->balance - $pendingWithdrawals;

        return view('admin.withdrawals.create', compact('availableBalance'));
    }

    /**
     * Store new withdrawal request
     */
    public function store(Request $request)
    {
        Log::info('Withdrawal store method called', ['user_id' => Auth::id()]);
        
        try {
            $validated = $request->validate([
                'amount' => 'required|numeric|min:50000',
                'method' => 'required|in:bank_transfer,e_wallet',
                'account_number' => 'nullable|string',
                'bank_name' => 'nullable|string',
                'account_holder' => 'nullable|string',
                'e_wallet_type' => 'nullable|in:dana,ovo,gopay,linkaja',
                'e_wallet_number' => 'nullable|string',
            ]);
            Log::info('Validation passed', ['validated' => $validated]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed', ['errors' => $e->errors()]);
            throw $e;
        }

        $user = Auth::user();
        
        $pendingWithdrawals = Withdrawal::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');
        
        $availableBalance = $user->balance - $pendingWithdrawals;

        if ($validated['amount'] > $availableBalance) {
            return back()->with('error', 'Saldo tidak mencukupi untuk penarikan')->withInput();
        }

        $accountInfo = '';
        if ($validated['method'] === 'bank_transfer') {
            $accountInfo = ($validated['bank_name'] ?? 'Bank') . ' - ' . ($validated['account_number'] ?? 'Rekening Simulasi');
        } else {
            $accountInfo = strtoupper($validated['e_wallet_type'] ?? 'e_wallet') . ' - ' . ($validated['e_wallet_number'] ?? 'Nomor Simulasi');
        }

        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'method' => $validated['method'],
            'account_info' => $accountInfo,
            'bank_name' => $validated['bank_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'account_holder' => $validated['account_holder'] ?? null,
            'e_wallet_type' => $validated['e_wallet_type'] ?? null,
            'e_wallet_number' => $validated['e_wallet_number'] ?? null,
            'status' => 'completed',
        ]);
        
        $user->balance -= $validated['amount'];
        $user->save();
        
        Log::info('Withdrawal created and balance updated', [
            'withdrawal_id' => $withdrawal->id, 
            'amount' => $withdrawal->amount,
            'new_balance' => $user->balance
        ]);

        return redirect()->route('admin.withdrawals.index')
            ->with('success', 'Penarikan berhasil! Saldo Anda telah dikurangi sebesar Rp ' . number_format($validated['amount'], 0, ',', '.'));
    }

    /**
     * Show withdrawal details
     */
    public function show($id)
    {
        $withdrawal = Withdrawal::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('admin.withdrawals.show', compact('withdrawal'));
    }
}