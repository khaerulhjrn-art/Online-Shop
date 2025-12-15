<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $query = Withdrawal::with('store.user');
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $withdrawals = $query->latest()->paginate(20);
        
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        $withdrawal->update([
            'status' => 'completed',
            'notes' => $validated['notes'] ?? null,
            'processed_at' => now(),
        ]);
        
        // TODO: Send email notification to seller
        
        return back()->with('success', 'Withdrawal approved and completed');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate([
            'notes' => 'required|string',
        ]);

        $withdrawal->update([
            'status' => 'rejected',
            'notes' => $validated['notes'],
            'processed_at' => now(),
        ]);
        
        // TODO: Send email notification to seller
        
        return back()->with('success', 'Withdrawal rejected');
    }
}
