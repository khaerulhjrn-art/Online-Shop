<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    public function index()
    {
        $store = Auth::user()->store;
        $withdrawals = $store->withdrawals()->latest()->paginate(20);
        $availableBalance = $store->available_balance;

        return view('seller.withdrawals.index', compact('withdrawals', 'availableBalance'));
    }

    public function create()
    {
        $store = Auth::user()->store;
        $availableBalance = $store->available_balance;

        if ($availableBalance < 50000) {
            return back()->with('error', 'Minimum withdrawal amount is Rp 50,000');
        }

        return view('seller.withdrawals.create', compact('availableBalance'));
    }

    public function store(Request $request)
    {
        $store = Auth::user()->store;

        $validated = $request->validate([
            'amount' => 'required|numeric|min:50000|max:' . $store->available_balance,
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $validated['store_id'] = $store->id;
        $validated['status'] = 'pending';

        Withdrawal::create($validated);

        return redirect()->route('seller.withdrawals.index')
            ->with('success', 'Withdrawal request submitted successfully');
    }
}